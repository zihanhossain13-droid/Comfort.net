<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Brand;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\User;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $products = Product::latest()->get();
        $orders = Order::with('items.product')->latest()->limit(30)->get();
        $categories = Category::all();
$brands = Brand::orderBy('sort_order')
    ->orderBy('id')
    ->get();
        $heroSlides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        $menuItems = MenuItem::orderBy('menu')->orderBy('sort_order')->orderBy('id')->get();
        $menuNames = MenuItem::menus();

        // Dashboard Metrics
        $totalSales = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalOrders = Order::count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $productsCount = Product::count();
        $activeProductsCount = Product::where('is_active', true)->count();
        
        $customerCount = User::where('is_admin', false)->count();
        if ($customerCount === 0) {
            $customerCount = Order::distinct('email')->count('email') ?: Order::count();
        }

        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'products',
            'orders',
            'categories',
'brands',
            'heroSlides',
            'menuItems',
            'menuNames',
            'totalSales',
            'totalOrders',
            'pendingOrdersCount',
            'productsCount',
            'activeProductsCount',
            'customerCount',
            'statusCounts'
        ));
    }

    private function syncProductToMenu(Product $product): void
{
    $categorySlug = $product->category?->slug;

    $menu = MenuItem::CATEGORY_MENU[$categorySlug]
        ?? ($product->category?->show_in_navbar ? MenuItem::menuKeyForCategory($categorySlug) : null);

    // Product no longer belongs to a navbar-supported category.
    if (!$menu) {
        MenuItem::where('product_id', $product->id)->delete();
        return;
    }

    $existing = MenuItem::where('product_id', $product->id)->first();

    if ($existing) {
        $existing->update([
            'menu' => $menu,
            'title' => $product->name,
            'image' => $product->image,
            'link' => 'product/' . $product->slug . '.html',
            'price' => $product->price,
            'is_active' => $product->is_active,
        ]);

        return;
    }

    $sortOrder = (int) MenuItem::where('menu', $menu)
        ->max('sort_order') + 1;

    MenuItem::create([
        'menu' => $menu,
        'product_id' => $product->id,
        'title' => $product->name,
        'image' => $product->image,
        'link' => 'product/' . $product->slug . '.html',
        'price' => $product->price,
        'sort_order' => $sortOrder,
        'is_active' => $product->is_active,
    ]);
}

    public function storeProduct(Request $r)
    {
        \Log::info('STORE PRODUCT REQUEST', $r->all());

        $data = $r->validate([
            'name' => 'required',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'brand_id' => 'nullable|exists:brands,id',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:1000',
            'gallery_images' => 'nullable|array|max:20',
            'gallery_images.*' => 'string|max:1000',
            'description' => 'nullable|string',
              'variant_group_id' => 'nullable|exists:products,id',
              'variant_color' => 'nullable|string|max:100',
              'sizes' => 'nullable|string|max:255',
            'benefits' => 'nullable|string',
            'use_to' => 'nullable|string',
            'is_popular' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_active' => 'boolean'
        ]);

        $data['is_active'] = $r->boolean('is_active', true);
        $data['discount_percentage'] = $data['discount_percentage'] ?? 0;

        if (!empty($data['variant_group_id'])) {
            $groupProduct = Product::find($data['variant_group_id']);

            $data['variant_group_id'] =
                $groupProduct?->variant_group_id ?: $groupProduct?->id;
        }

        if (empty($data['slug'])) {
            $baseSlug = \Illuminate\Support\Str::slug($data['name']);
            $slug = $baseSlug;
            $counter = 2;

            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $data['slug'] = $slug;
        }


       $p = Product::create($data);

return response()->json([
    'message' => 'Product created',
    'product' => $p
]);

        return response()->json([
            'message' => 'Product created',
            'product' => $p
        ]);
    }
public function updateProduct(Request $r, Product $product)
    {
        \Log::info('UPDATE PRODUCT REQUEST', [
            'product_id' => $product->id,
            'category_id' => $r->input('category_id'),
            'name' => $r->input('name'),
        ]);
        $data = $r->validate([
            'name' => 'sometimes|required',
            'slug' => 'sometimes|required|unique:products,slug,' . $product->id,
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'sometimes|numeric|min:0',
            'discount_percentage' => 'sometimes|nullable|numeric|min:0|max:100',
            'brand_id' => 'nullable|exists:brands,id',
            'stock' => 'sometimes|integer|min:0',
            'image' => 'nullable|string|max:1000',
            'gallery_images' => 'sometimes|nullable|array|max:20',
            'gallery_images.*' => 'string|max:1000',
            'description' => 'nullable|string',
              'variant_group_id' => 'nullable|exists:products,id',
              'variant_color' => 'nullable|string|max:100',
              'sizes' => 'nullable|string|max:255',
            'benefits' => 'nullable|string',
            'use_to' => 'nullable|string',
            'is_popular' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_active' => 'boolean'
        ]);

        if ($r->has('is_popular')) {
            $data['is_popular'] = $r->boolean('is_popular');
        }

        if ($r->has('is_new_arrival')) {
            $data['is_new_arrival'] = $r->boolean('is_new_arrival');
        }

        if ($r->has('is_active')) {
            $data['is_active'] = $r->boolean('is_active');
        }

        $product->update($data);
$product->refresh();

return response()->json([
    'message' => 'Product updated',
    'product' => $product
]);

        return response()->json([
            'message' => 'Product updated',
            'product' => $product
        ]);
    }

    public function deleteProduct(Product $product)
{
    MenuItem::where('product_id', $product->id)->delete();

    $product->delete();

    return response()->json([
        'message' => 'Deleted'
    ]);
}
    public function storeCategory(Request $r)
    {
        \Log::info('CATEGORY IMAGE DEBUG', [
            'hasFile' => $r->hasFile('image'),
            'file' => $r->file('image')?->getClientOriginalName(),
            'mime' => $r->file('image')?->getMimeType(),
            'extension' => $r->file('image')?->getClientOriginalExtension(),
        ]);

        $data = $r->validate([
            'name' => 'required|string|max:255',
            'navbar_name' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:8192',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $r->boolean('is_active', true);

        // A new category takes a free navbar slot automatically; when all slots are used it stays unmarked.
        $data['show_in_navbar'] = $data['is_active']
            && Category::where('show_in_navbar', true)->count() < Category::NAVBAR_LIMIT;

        if ($r->hasFile('image')) {
            $data['image'] = ImageUpload::saveToUploads($r->file('image'));
        }

        $category = Category::create($data);

        return response()->json([
            'message' => 'Category created successfully',
            'category' => $category,
        ]);
    }

    public function updateCategory(Request $r, Category $category)
    {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'navbar_name' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if (
            $r->filled('parent_id') &&
            (int) $r->input('parent_id') === (int) $category->id
        ) {
            return response()->json([
                'message' => 'A category cannot be its own parent.'
            ], 422);
        }

        if ($r->hasFile('image')) {
            $r->validate([
                'image' => 'image|mimes:jpg,jpeg,png,webp,gif|max:8192',
            ]);

            $data['image'] = ImageUpload::saveToUploads($r->file('image'));
        }

        if (!$r->hasFile('image')) {
            $data['image'] = $category->image;
        }

        $data['parent_id'] =
            $r->input('parent_id') === ''
                ? null
                : $r->input('parent_id');

        $data['sort_order'] =
            $r->input('sort_order') === ''
                ? 0
                : (int) $r->input('sort_order');

        $data['is_active'] = $r->boolean('is_active');

        $category->update($data);

        return response()->json([
            'message' => 'Category updated successfully',
            'category' => $category->fresh(),
        ]);
    }

public function deleteCategory(Category $category)
{
    $category->delete();

    return response()->json([
        'message' => 'Category deleted successfully',
    ]);
}
    public function orders()
    {
        return Order::with('items.product')->latest()->paginate(30);
    }
public function toggleCategoryStatus(Category $category)
{
    $category->update([
        'is_active' => !$category->is_active
    ]);

    return response()->json([
        'message' => 'Category status updated',
        'is_active' => $category->is_active
    ]);
}
    public function toggleCategoryNavbar(Request $r, Category $category)
    {
        $data = $r->validate([
            'show_in_navbar' => 'required|boolean',
        ]);

        $mark = (bool) $data['show_in_navbar'];

        if ($mark && !$category->show_in_navbar) {
            $others = Category::where('show_in_navbar', true)
                ->where('id', '!=', $category->id)
                ->count();

            if ($others >= Category::NAVBAR_LIMIT) {
                return response()->json([
                    'message' => 'You can show at most ' . Category::NAVBAR_LIMIT . ' categories in the navbar. Untick one first.',
                ], 422);
            }
        }

        $category->update(['show_in_navbar' => $mark]);

        return response()->json([
            'message' => $mark ? 'Added to navbar' : 'Removed from navbar',
            'show_in_navbar' => $category->show_in_navbar,
            'marked_count' => Category::where('show_in_navbar', true)->count(),
        ]);
    }

    public function updateCategoryNavbarName(Request $r, Category $category)
    {
        $data = $r->validate([
            'navbar_name' => 'nullable|string|max:255',
        ]);

        $category->update(['navbar_name' => $data['navbar_name'] ?? null]);

        return response()->json([
            'message' => 'Navbar name updated',
            'navbar_name' => $category->navbar_name,
        ]);
    }

    public function storeBrand(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:brands,slug',
            'image' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $brand = Brand::create($validated);

        return response()->json([
            'message' => 'Brand created successfully',
            'brand' => $brand,
        ]);
    }

    public function updateBrand(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:brands,slug,' . $brand->id,
            'image' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $brand->update($validated);

        return response()->json([
            'message' => 'Brand updated successfully',
            'brand' => $brand->fresh(),
        ]);
    }

public function deleteBrand(Brand $brand)
{
    $brand->delete();

    return response()->json([
        'success' => true,
        'message' => 'Brand deleted successfully',
    ]);
}

public function toggleBrandStatus(Brand $brand)
{
    $brand->update([
        'is_active' => !$brand->is_active,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Brand status updated successfully',
        'is_active' => $brand->is_active,
    ]);
}
    public function updateOrderStatus(Request $r, Order $order)
    {
        $d = $r->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled'
        ]);

        $order->update([
            'status' => $d['status']
        ]);

        return response()->json([
            'message' => 'Status updated',
            'order' => $order
        ]);
    }
    
}