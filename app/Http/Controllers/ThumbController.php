<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Small, cached WebP versions of the big uploaded images.
 *
 *   /thumb/160/storage/uploads/photo.png  ->  max 160px wide WebP, made once and cached
 *
 * A 2 MB product photo shown in an 80px circle becomes a ~3 KB file, which is what
 * makes pages like "Explore Categories" load instantly. If anything goes wrong
 * (no GD/WebP on the server, unreadable file) the original image is served instead.
 */
class ThumbController extends Controller
{
    private const WIDTHS = [80, 120, 160, 240, 320, 480, 640, 800];

    public function show(Request $request, int $width, string $path)
    {
        abort_unless(in_array($width, self::WIDTHS, true), 404);

        $path = ltrim(str_replace('\\', '/', $path), '/');

        // Only images from the shop's own folders; no "..", no other file types.
        abort_if(str_contains($path, '..'), 404);
        abort_unless(
            preg_match('#^(storage/uploads|images)/[^/]+\.(png|jpe?g|webp)$#i', $path) === 1,
            404
        );

        $source = public_path($path);
        abort_unless(is_file($source), 404);

        $dir = public_path('storage/thumbs/' . $width);
        $cached = $dir . '/' . md5($path . '|' . filemtime($source)) . '.webp';

        if (!is_file($cached)) {
            if (!self::make($source, $cached, $width)) {
                // Could not build a thumbnail: fall back to the original file.
                return response()->file($source, [
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        }

        return response()->file($cached, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    private static function make(string $source, string $target, int $maxWidth): bool
    {
        if (!function_exists('imagecreatetruecolor') || !function_exists('imagewebp')) {
            return false;
        }

        $info = @getimagesize($source);
        if (!$info) {
            return false;
        }

        [$w, $h, $type] = $info;

        // Guard against decompression bombs (very large images need a lot of memory).
        if ($w < 1 || $h < 1 || ($w * $h) > 40000000) {
            return false;
        }

        switch ($type) {
            case IMAGETYPE_PNG:
                $img = @imagecreatefrompng($source);
                break;
            case IMAGETYPE_JPEG:
                $img = @imagecreatefromjpeg($source);
                break;
            case IMAGETYPE_WEBP:
                $img = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($source) : false;
                break;
            default:
                $img = false;
        }

        if (!$img) {
            return false;
        }

        // Only ever make the picture smaller.
        if ($w > $maxWidth) {
            $newW = $maxWidth;
            $newH = max(1, (int) round($h * ($maxWidth / $w)));
        } else {
            $newW = $w;
            $newH = $h;
        }

        $dst = imagecreatetruecolor($newW, $newH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);

        $dir = dirname($target);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            return false;
        }

        // Write to a temp name first so a half-written file is never served.
        $tmp = $target . '.tmp' . getmypid();
        $ok = @imagewebp($dst, $tmp, 82);

        if ($ok && @rename($tmp, $target)) {
            return true;
        }

        @unlink($tmp);

        return false;
    }
}
