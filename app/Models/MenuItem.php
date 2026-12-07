<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    public const MENUS = [
        'foam' => 'Foam',
        'mattress' => 'Mattress',
        'pillow' => 'Pillow & Cushions',
        'duvet' => 'Duvets & Quilts',
    ];

    /**
     * Which navbar mega-menu each product category feeds (category slug => menu key).
     * Single source of truth: used by AdminController (syncProductToMenu)
     * and SiteContentController (public navbar data).
     */
    public const CATEGORY_MENU = [
        'comfort-foam' => 'foam',
        'foam' => 'foam',
        'mattress' => 'mattress',
        'aram' => 'pillow',
        'pillow-cushions' => 'pillow',
        'sleep-time' => 'duvet',
        'duvet-quilts' => 'duvet',
    ];

    /**
     * Menu key a category feeds: the fixed ones above, otherwise the category slug itself,
     * so a category the admin adds to the navbar gets its own mega menu.
     */
    public static function menuKeyForCategory(?string $slug): ?string
    {
        $slug = \Illuminate\Support\Str::slug((string) $slug);

        if ($slug === '') {
            return null;
        }

        return self::CATEGORY_MENU[$slug] ?? $slug;
    }

    /**
     * Every menu the admin can pick as "Target Menu": the fixed menus plus
     * every active category shown in the navbar (key => label).
     */
    public static function menus(): array
    {
        $menus = self::MENUS;

        $categories = \App\Models\Category::where('is_active', true)
            ->where('show_in_navbar', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(\App\Models\Category::NAVBAR_LIMIT)
            ->get(['name', 'navbar_name', 'slug']);

        foreach ($categories as $category) {
            $key = self::menuKeyForCategory($category->slug);

            if ($key && !isset($menus[$key])) {
                $menus[$key] = $category->navbar_name ?: $category->name;
            }
        }

        return $menus;
    }

    protected $fillable = [
        'menu',
        'product_id',
        'title',
        'image',
        'link',
        'price',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}