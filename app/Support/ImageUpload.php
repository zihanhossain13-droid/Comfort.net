<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * One place for saving admin-uploaded images.
 *
 * Previously this exact block (create folder -> build unique name -> move file)
 * was copy-pasted in AdminController::storeCategory, AdminController::updateCategory
 * and AdminContentController::upload.
 */
class ImageUpload
{
    /**
     * Save an image into public/storage/uploads and return the web path
     * that gets stored in the database (e.g. "storage/uploads/20260929_101500_ab12cd34.png").
     * An identical file that is already stored is reused, so duplicates are not created.
     */
    public static function saveToUploads(UploadedFile $file): string
    {
        $dir = '/home/comfortfoam/public_html/storage/uploads';

        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        // Same image uploaded again -> reuse the file already stored instead of saving a copy.
        $size = $file->getSize();
        $hash = md5_file($file->getRealPath());

        foreach (glob($dir . '/*') ?: [] as $existing) {
            if (is_file($existing) && filesize($existing) === $size && md5_file($existing) === $hash) {
                return 'storage/uploads/' . basename($existing);
            }
        }

        $name = date('Ymd_His') . '_' .
            bin2hex(random_bytes(4)) . '.' .
            strtolower($file->extension());

        $file->move($dir, $name);

        return 'storage/uploads/' . $name;
    }
}
