<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        // Listing pages ask for main products only (variants are shown on the main product page).
        if ($request->boolean('hide_variants')) {
            $query->withoutVariants();
        }

        // Filter by category ID
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        // Explicit list of product slugs (used by the homepage sections)
        if ($request->filled('slugs')) {
            $query->whereIn('slug', array_filter(explode(',', (string) $request->input('slugs'))));
        }

        // Exact category slug (used by the homepage brand sections)
        if ($request->filled('category_slug')) {
            $slug = (string) $request->input('category_slug');
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        // Filter by category ID, slug, or multiple categories.
        // Parent categories automatically include all descendants.
        if ($request->filled('category')) {
            $rawCategories = $request->input('category');

            if (!is_array($rawCategories)) {
                $rawCategories = preg_split(
                    '/\s*,\s*/',
                    (string) $rawCategories,
                    -1,
                    PREG_SPLIT_NO_EMPTY
                );
            }

            $selectedCategoryIds = [];

            foreach ($rawCategories as $rawCategory) {
                $rawCategory = trim((string) $rawCategory);

                if ($rawCategory === '') {
                    continue;
                }

                $categoryId = null;

                if (is_numeric($rawCategory)) {
                    $categoryId = (int) $rawCategory;
                } else {
                    $categoryId = Category::where('slug', $rawCategory)
                        ->orWhere('name', $rawCategory)
                        ->value('id');
                }

                if (!$categoryId) {
                    continue;
                }

                // Include selected category itself.
                $selectedCategoryIds[] = $categoryId;

                // Include all descendants recursively.
                $pendingIds = [$categoryId];

                while (!empty($pendingIds)) {
                    $childIds = Category::whereIn('parent_id', $pendingIds)
                        ->pluck('id')
                        ->map(fn ($id) => (int) $id)
                        ->all();

                    if (empty($childIds)) {
                        break;
                    }

                    $newChildIds = array_values(array_diff(
                        $childIds,
                        $selectedCategoryIds
                    ));

                    if (empty($newChildIds)) {
                        break;
                    }

                    $selectedCategoryIds = array_merge(
                        $selectedCategoryIds,
                        $newChildIds
                    );

                    $pendingIds = $newChildIds;
                }
            }

            $selectedCategoryIds = array_values(
                array_unique(
                    array_map('intval', $selectedCategoryIds)
                )
            );

            if (!empty($selectedCategoryIds)) {
                $query->whereIn('category_id', $selectedCategoryIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }
                // Filter by brand ID
        if ($request->filled('brand_id')) {
            $brand = $request->input('brand_id');

            if (is_array($brand)) {
                $query->whereIn('brand_id', $brand);
            } else {
                $query->where('brand_id', (int) $brand);
            }
        }


        // Filter by size. Product sizes are stored as a comma/newline separated string.
        if ($request->filled('size')) {
            $sizes = $request->input('size');
            $sizes = is_array($sizes) ? $sizes : [$sizes];
            $sizes = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $sizes)));
            if ($sizes) {
                $query->where(function ($q) use ($sizes) {
                    foreach ($sizes as $size) {
                        $q->orWhere('sizes', 'like', '%' . $size . '%');
                    }
                });
            }
        }

        // Search in name and description
        $search = $request->input('search', $request->input('search_products'));
        if (!empty($search)) {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('slug', 'like', "%{$term}%");
            });
        }

        // Minimum price
        $minPrice = $request->input('min_price', $request->input('minimum_price'));
        if ($minPrice !== null && $minPrice !== '') {
            $query->where('price', '>=', (float) $minPrice);
        }

        // Maximum price
        $maxPrice = $request->input('max_price', $request->input('maximum_price'));
        if ($maxPrice !== null && $maxPrice !== '' && (float) $maxPrice > 0) {
            $query->where('price', '<=', (float) $maxPrice);
        }

        // Sorting
        $sort = $request->input('sort', $request->input('onChangeProductFilter'));
        switch ($sort) {
            case 'price_asc':
            case '1':
            case 'low_to_high':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
            case '2':
            case 'high_to_low':
                $query->orderBy('price', 'desc');
                break;
            case 'id_asc':
                $query->orderBy('id', 'asc');
                break;
            case 'name_asc':
            case 'a_to_z':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
            case 'z_to_a':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $perPage = $request->integer('per_page', 24);
        return response()->json($query->paginate($perPage));
    }

    public function filterOptions()
    {
        // Return the complete active category tree. The tree is built recursively so
        // newly-created nested categories are shown automatically at any depth.
        $activeProduct = fn ($q) => $q->where('is_active', true)
            ->whereHas('category', fn ($cq) => $cq->where('is_active', true));

        $allCategories = Category::where('is_active', true)
            ->withCount(['products' => $activeProduct])
            ->orderBy('sort_order')->orderBy('id')
            ->get(['id', 'name', 'slug', 'parent_id', 'sort_order']);

        $byParent = $allCategories->groupBy(function ($category) {
            return $category->parent_id === null ? 'root' : (string) $category->parent_id;
        });

        $buildTree = function ($parentKey) use (&$buildTree, $byParent) {
            return ($byParent->get($parentKey, collect()))->map(function ($category) use (&$buildTree) {
                $children = $buildTree((string) $category->id);
                $category->setAttribute('product_count', (int) $category->products_count);
                unset($category->products_count);
                $category->setRelation('children', $children->values());
                return $category;
            })->values();
        };

        $categories = $buildTree('root');

        $brands = \App\Models\Brand::where('is_active', true)
            ->withCount(['products' => $activeProduct])
            ->orderBy('sort_order')->orderBy('id')
            ->get(['id', 'name', 'slug'])
            ->map(function ($brand) {
                $brand->setAttribute('product_count', $brand->products_count);
                unset($brand->products_count);
                return $brand;
            });

        $rows = Product::where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->pluck('sizes');

        $sizes = [];
        foreach ($rows as $value) {
            foreach (preg_split('/[,\n\r]+/', (string) $value) as $size) {
                $size = trim($size);
                if ($size !== '') $sizes[$size] = true;
            }
        }
        $sizes = array_keys($sizes);
        natcasesort($sizes);
        $sizes = array_values($sizes);

        return response()->json([
            'categories' => $categories,
            'brands' => $brands->values(),
            'sizes' => $sizes,
        ])->header('Cache-Control', 'no-store');
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return response()->json($product->load('category'));
    }

    /**
     * Public product detail page: /product/{slug}.html
     *
     * The shop ships static pages for the original products (public/product/*.html).
     * Those are served directly by the web server. Any product added later from the
     * admin dashboard has no static file, so this renders the same page design
     * from the database instead of returning a 404.
     */
    public function page(string $slug)
    {
        $product = Product::with(['category', 'brand'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $resolve = function (?string $path): string {
            $path = trim((string) $path);
            // A Windows file path (C:\fakepath\pic.png, C:/xampp/.../pic.webp) is not a
            // web path: keep just the file name and look for it in the site folders.
            if (preg_match('#^[A-Za-z]:[\\\\/]#', $path)) {
                $name = basename(str_replace('\\', '/', $path));
                $path = '';
                foreach (['images/', 'storage/uploads/'] as $dir) {
                    if (is_file(public_path($dir . $name))) {
                        $path = $dir . $name;
                        break;
                    }
                }
            }
            if ($path === '') {
                $path = 'images/logo.jpg';
            }
            return preg_match('#^(https?:)?//#', $path) ? $path : asset(ltrim($path, '/'));
        };

        $images = collect(array_merge([$product->image], $product->gallery_images ?? []))
            ->filter(fn ($path) => is_string($path) && trim($path) !== '')
            ->unique()
            ->map($resolve)
            ->values()
            ->all();
        if (!$images) {
            $images = [$resolve(null)];
        }
        // Same-product color/variant products.
        $variantGroupId = $product->variant_group_id ?: $product->id;

        $variantProducts = Product::where('is_active', true)
            ->where(function ($query) use ($variantGroupId) {
                $query->where('id', $variantGroupId)
                    ->orWhere('variant_group_id', $variantGroupId);
            })
            ->orderBy('id')
            ->get();

        $variantProducts->each(function ($variant) use ($resolve) {
            $variant->variant_image_url = $resolve($variant->image);
        });


        $categoryName = $product->category->name ?? 'Products';
        $categoryLink = 'product-search.html';
        if ($product->category && file_exists(public_path('pages/' . $product->category->slug . '.html'))) {
            $categoryLink = '../pages/' . $product->category->slug . '.html';
        }

        $related = Product::where('is_active', true)
            ->withoutVariants()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product) {
                $query->where('category_id', $product->category_id);
            })
            ->latest()
            ->limit(4)
            ->get();

        $sizeList = array_values(array_filter(array_map('trim', explode(',', (string) $product->sizes)), 'strlen'));
        $benefitList = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $product->benefits)), 'strlen'));
        $categories = Category::where('is_active', true)
    ->orderBy('sort_order')
    ->orderBy('id')
    ->get();


    $menuItems = MenuItem::where('is_active', true)
        ->orderBy('menu')
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

        // Database-driven mega menu products.
        // Each active top-level category supplies up to 6 active products.
        $megaProducts = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with([
                'products' => function ($query) {
                    $query->where('is_active', true)->withoutVariants()
                        ->orderByDesc('id')
                        ->limit(6);
                }
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->keyBy('slug');

        $settings = SiteSetting::exists() ? SiteSetting::pluck('value', 'key') : null;

return view('product-detail', compact(
    'product',
    'images',
    'variantProducts',
    'categoryName',
    'categoryLink',
    'related',
    'sizeList',
    'benefitList',
    'menuItems',
    'categories',
    'megaProducts',
    'settings'
));
    }
}








