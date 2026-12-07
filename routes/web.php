<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminSiteController;
use App\Http\Controllers\SiteContentController;
use App\Models\Category;
use App\Http\Controllers\AdminOrderReportController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/


Route::get('/site-content', [SiteContentController::class, 'index']);


// Homepage
Route::get('/', function () {
    return response()->file(public_path('index.html'));
});


// Product detail pages
Route::get(
    '/product/{slug}.html',
    [\App\Http\Controllers\ProductController::class, 'page']
)->where('slug', '[^/]+')
 ->name('product.page');


// Product URL without .html
Route::get(
    '/product/{slug}',
    fn (string $slug) => redirect('/product/' . $slug . '.html')
)->where('slug', '[^/]+');


// ---------------------------------------------------------
// SMALL CACHED IMAGES  (/thumb/160/storage/uploads/photo.png)
// ---------------------------------------------------------
Route::get('/thumb/{width}/{path}', [\App\Http\Controllers\ThumbController::class, 'show'])
    ->where('width', '[0-9]+')
    ->where('path', '.+')
    ->name('thumb');

// ---------------------------------------------------------
// ACTIVE CATEGORIES
// ---------------------------------------------------------
// IMPORTANT:
// This route MUST stay outside auth middleware.
// Frontend needs to access it without login.
//
// Example response:
// ["comfort-foam","mattress","aram"]
//
Route::get('/active-categories', function () {

    return response()->json(
        Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'image',
                'parent_id',
                'sort_order',
                'is_active'
            ])
            ->values()
    );

})->name('active.categories');
/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::post(
    '/auth/register',
    [AuthController::class, 'register']
)->name('auth.register');


Route::post(
    '/auth/login',
    [AuthController::class, 'login']
)->name('auth.login');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::middleware(['auth:admin', 'admin'])->group(function () {

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::post('/admin/view-storefront', [AdminAuthController::class, 'viewStorefront'])
        ->name('admin.storefront');

    // Dashboard
    Route::get(
        '/admin',
        [AdminController::class, 'dashboard']
    );


    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/products',
        [AdminController::class, 'storeProduct']
    );

    Route::put(
        '/admin/products/{product}',
        [AdminController::class, 'updateProduct']
    );

    Route::delete(
        '/admin/products/{product}',
        [AdminController::class, 'deleteProduct']
    );


    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */

    Route::post(
    '/admin/categories',
    [AdminController::class, 'storeCategory']
);

Route::put(
    '/admin/categories/{category}',
    [AdminController::class, 'updateCategory']
);

Route::delete(
    '/admin/categories/{category}',
    [AdminController::class, 'deleteCategory']
);

Route::patch(
    '/admin/categories/{category}/toggle-status',
    [AdminController::class, 'toggleCategoryStatus']
);

Route::patch(
    '/admin/categories/{category}/navbar-toggle',
    [AdminController::class, 'toggleCategoryNavbar']
);

Route::patch(
    '/admin/categories/{category}/navbar-name',
    [AdminController::class, 'updateCategoryNavbarName']
);

    // Brands (admin only)
    Route::post('/admin/brands', [AdminController::class, 'storeBrand']);
    Route::put('/admin/brands/{brand}', [AdminController::class, 'updateBrand']);
    Route::delete('/admin/brands/{brand}', [AdminController::class, 'deleteBrand']);
    Route::patch('/admin/brands/{brand}/toggle-status', [AdminController::class, 'toggleBrandStatus']);


    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/orders',
        [AdminController::class, 'orders']
    );

    Route::patch(
        '/admin/orders/{order}/status',
        [AdminController::class, 'updateOrderStatus']
    );

/*
|--------------------------------------------------------------------------
| Order Reports
|--------------------------------------------------------------------------
*/

Route::get(
    '/admin/order-reports',
    [AdminOrderReportController::class, 'index']
)->name('admin.order-reports');

Route::get(
    '/admin/order-reports/export/csv',
    [AdminOrderReportController::class, 'exportCsv']
)->name('admin.order-reports.export.csv');

Route::get(
    '/admin/order-reports/print',
    [AdminOrderReportController::class, 'print']
)->name('admin.order-reports.print');
    /*
    |--------------------------------------------------------------------------
    | Homepage Hero Slider
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/upload',
        [AdminContentController::class, 'upload']
    );

    Route::post(
        '/admin/video-upload',
        [AdminContentController::class, 'uploadVideo']
    );

    Route::post(
        '/admin/hero-slides',
        [AdminContentController::class, 'storeHero']
    );

    Route::put(
        '/admin/hero-slides/{heroSlide}',
        [AdminContentController::class, 'updateHero']
    );

    Route::delete(
        '/admin/hero-slides/{heroSlide}',
        [AdminContentController::class, 'deleteHero']
    );


    /*
    |--------------------------------------------------------------------------
    | Navbar Menu Products
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/menu-items',
        [AdminContentController::class, 'storeMenuItem']
    );
    Route::post(
    '/admin/menu-items/bulk',
    [AdminContentController::class, 'storeMultipleMenuItems']
);

    Route::put(
        '/admin/menu-items/{menuItem}',
        [AdminContentController::class, 'updateMenuItem']
    );

    Route::delete(
        '/admin/menu-items/{menuItem}',
        [AdminContentController::class, 'deleteMenuItem']
    );


    /*
    |--------------------------------------------------------------------------
    | Site Content
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/content',
        [AdminSiteController::class, 'page']
    );

    Route::put(
        '/admin/settings',
        [AdminSiteController::class, 'saveSettings']
    );

    Route::post(
        '/admin/content-items',
        [AdminSiteController::class, 'storeItem']
    );
    Route::put(
    '/admin/brand-products',
    [AdminSiteController::class, 'syncBrandProducts']
);
Route::put(
    '/admin/popular-products',
    [AdminSiteController::class, 'syncPopularProducts']
);

    Route::put(
        '/admin/content-items/{contentItem}',
        [AdminSiteController::class, 'updateItem']
    );

    Route::delete(
        '/admin/content-items/{contentItem}',
        [AdminSiteController::class, 'deleteItem']
    );

});


// Checkout is open to guests as well as signed-in customers.
Route::get('/checkout', function () {
    return response()->file(public_path('checkout.html'));
})->name('checkout');

// Cart and My Orders are also open to guests (guest data lives in the browser).
Route::get('/cart', function () {
    return response()->file(public_path('cart.html'));
})->name('cart');

Route::get('/orders', function () {
    return response()->file(public_path('orders.html'));
})->name('orders');


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

// Current user: the user, or 200 + null for guests (no 401 error in the browser console).
Route::get('/auth/me', [AuthController::class, 'me'])->name('auth.me');

Route::middleware('auth')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/auth/logout',
        [AuthController::class, 'logout']
    )->name('auth.logout');


    /*
    |--------------------------------------------------------------------------
    | Current User
    |--------------------------------------------------------------------------
    */



    /*
    |--------------------------------------------------------------------------
    | Account
    |--------------------------------------------------------------------------
    */

    Route::get('/account', function () {
        return response()->file(
            public_path('account.html')
        );
    })->name('account');


    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */



    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', function () {
        return response()->file(
            public_path('profile.html')
        );
    })->name('profile');


    /*
    |--------------------------------------------------------------------------
    | Update Profile
    |--------------------------------------------------------------------------
    */

    Route::put(
        '/auth/profile',
        [AuthController::class, 'updateProfile']
    )->name('auth.profile.update');


    /*
    |--------------------------------------------------------------------------
    | User Orders API
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/auth/orders',
        [AuthController::class, 'orders']
    )->name('auth.orders');


    /*
    |--------------------------------------------------------------------------
    | Profile CSS
    |--------------------------------------------------------------------------
    */

    
    Route::get('/styles/profile.css', function () {

        $path = public_path('styles/profile.css');

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'text/css',
        ]);

    });

});

