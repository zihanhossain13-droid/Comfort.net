<?php

namespace App\Http\Controllers;

use App\Models\{HeroSlide, MenuItem, SiteSetting, ContentItem, Category, Product};
use App\Support\SiteSchema;
use Illuminate\Support\Str;

/**
 * Public, read-only content for the storefront.
 */
class SiteContentController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'title', 'image', 'link']);

        // Navbar categories
        $navbarCategories = Category::where('is_active', true)
            ->where('show_in_navbar', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(Category::NAVBAR_LIMIT)
            ->get();

        $navbarData = [];

        foreach ($navbarCategories as $category) {
            $menuKey = MenuItem::menuKeyForCategory($category->slug);

            $products = [];

            if ($menuKey) {
                $products = MenuItem::where('menu', $menuKey)
                    ->where('is_active', true)
                    ->whereNotNull('product_id')
                    ->whereHas('product', function ($query) {
                        $query->where('is_active', true);
                    })
                    ->with('product:id,name,slug,image,price,discount_percentage')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->unique('product_id')
                    ->take(6)
                    ->map(function (MenuItem $item) {
                        return [
                            'id' => $item->product->id,
                            'title' => $item->product->name,
                            'image' => $item->product->image,
                            'link' => 'product/' . $item->product->slug . '.html',
                            'price' => $item->product->price,
                            'discount_percentage' => $item->product->discount_percentage,
                            'product_id' => $item->product->id,
                        ];
                    })
                    ->values()
                    ->all();
            }

            $navbarData[] = [
                'id' => $category->id,
                'name' => $category->name,
                'navbar_name' => $category->navbar_name ?: $category->name,
                'slug' => $category->slug,
                'products' => $products,
            ];
        }

        // Legacy menu response
        $menus = array_fill_keys(array_keys(MenuItem::menus()), []);

        foreach ($navbarData as $category) {
            $menuKey = MenuItem::menuKeyForCategory($category['slug']);

            if ($menuKey) {
                $menus[$menuKey] = $category['products'];
            }
        }

        // Popular Products
        $popularItems = ContentItem::where('list', 'popular')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($popularItems->isNotEmpty()) {
            $popularSlugs = $popularItems->where('is_active', true)
                ->pluck('link')
                ->filter()
                ->unique()
                ->values();

            $popularProductMap = Product::where('is_active', true)
                ->withoutVariants()
                ->whereIn('slug', $popularSlugs)
                ->get([
                    'id',
                    'name',
                    'slug',
                    'image',
                    'price',
                    'discount_percentage'
                ])
                ->keyBy('slug');

            $popularProducts = $popularItems
                ->where('is_active', true)
                ->map(fn ($item) => $popularProductMap->get($item->link))
                ->filter()
                ->values();
        } else {
            $popularProducts = Product::where('is_active', true)
                ->withoutVariants()
                ->whereHas('category', function ($query) {
                    $query->where('is_active', true);
                })
                ->orderByDesc('id')
                ->take(16)
                ->get([
                    'id',
                    'name',
                    'slug',
                    'image',
                    'price',
                    'discount_percentage'
                ]);
        }

        // Comfort Foam Brand Products
        $comfortFoamProducts = Product::where('is_active', true)
            ->withoutVariants()
            ->whereHas('brand', function ($query) {
                $query->where('slug', 'comfort-foam');
            })
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'image',
                'price',
                'discount_percentage'
            ]);

        // Aram / Pillow & Cushion Products
        $aramProducts = Product::where('is_active', true)
            ->withoutVariants()
            ->where('category_id', 3)
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'image',
                'price',
                'discount_percentage'
            ]);

        // Sleep Time / Duvets & Quilts Products
        $sleepTimeProducts = Product::where('is_active', true)
            ->withoutVariants()
            ->where('category_id', 4)
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'image',
                'price',
                'discount_percentage'
            ]);

        // All Products
        $allProducts = Product::where('is_active', true)
            ->withoutVariants()
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'image',
                'price',
                'discount_percentage'
            ]);

        // Comfort Mattress Products
        $mattressProducts = Product::where('is_active', true)
            ->withoutVariants()
            ->where('category_id', 2)
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'image',
                'price',
                'discount_percentage'
            ]);

        // Simple navbar links
        $navbarLinks = MenuItem::where('is_active', true)
            ->whereIn('menu', ['contact', 'about'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'menu', 'title', 'link', 'sort_order']);

        $settings = SiteSetting::pluck('value', 'key')->toArray();

// Missing settings-এর default values
foreach (SiteSchema::SETTINGS as $key => $definition) {

    if (!array_key_exists($key, $settings)) {

        $settings[$key] = match ($key) {
            'popular_mattresses_limit' => '4',
            'footer_phone' => $settings['phone_display']
                ?? $settings['phone']
                ?? '',
            default => '',
        };
    }
}

        // Editable content blocks
        $lists = [];

        if (ContentItem::exists()) {
            $lists = array_fill_keys(array_keys(SiteSchema::LISTS), []);

            $rows = ContentItem::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            foreach ($rows as $r) {
                if (!isset($lists[$r->list])) {
                    continue;
                }

                $lists[$r->list][] = [
                    'id' => $r->id,
                    'title' => $r->title,
                    'text' => $r->text,
                    'image' => $r->image,
                    'link' => $r->link,
                ];
            }

            // Homepage brand_products
            if (!empty($lists['brand_products'])) {
                $selectedSlugs = collect($lists['brand_products'])
                    ->pluck('link')
                    ->filter()
                    ->unique()
                    ->values();

                $selectedProducts = Product::where('is_active', true)
                    ->whereIn('slug', $selectedSlugs)
                    ->get([
                        'id',
                        'name',
                        'slug',
                        'image',
                        'price',
                        'discount_percentage'
                    ]);

                $productMap = $selectedProducts->keyBy('slug');

                foreach ($lists['brand_products'] as &$brandProduct) {
                    $product = $productMap->get($brandProduct['link']);

                    $brandProduct['product'] = $product ? [
                        'id' => $product->id,
                        'name' => $product->name,
                        'slug' => $product->slug,
                        'image' => $product->image,
                        'price' => $product->price,
                        'discount_percentage' => $product->discount_percentage,
                    ] : null;
                }

                unset($brandProduct);
            }

            // Popular Mattresses and New Arrivals
            foreach (['popular_mattresses', 'new_arrivals'] as $productList) {
                if (empty($lists[$productList])) {
                    continue;
                }

                $slugs = collect($lists[$productList])
                    ->pluck('link')
                    ->filter()
                    ->unique()
                    ->values();

                $products = Product::where('is_active', true)
                    ->whereIn('slug', $slugs)
                    ->get([
                        'id',
                        'name',
                        'slug',
                        'image',
                        'price',
                        'discount_percentage'
                    ])
                    ->keyBy('slug');

                foreach ($lists[$productList] as &$item) {
                    $product = $products->get($item['link']);

                    $item['product'] = $product ? [
                        'id' => $product->id,
                        'name' => $product->name,
                        'slug' => $product->slug,
                        'image' => $product->image,
                        'price' => $product->price,
                        'discount_percentage' => $product->discount_percentage,
                    ] : null;
                }

                unset($item);
            }
        }

        return response()->json([
            'hero' => $slides->values(),
            'categories' => $navbarData,
            'popular_products' => $popularProducts,
            'comfort_foam_products' => $comfortFoamProducts,
            'mattress_products' => $mattressProducts,
            'aram_products' => $aramProducts,
            'sleep_time_products' => $sleepTimeProducts,
            'all_products' => $allProducts,
            'menus' => $menus,
            'navbar_links' => $navbarLinks,
            'settings' => $settings,
            'lists' => $lists ?: null,
        ])->header('Cache-Control', 'no-store');
    }
}