<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BundleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\ZoneController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Store\AccountController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CatalogController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\OrderController;
use App\Http\Controllers\Store\StoreSwitchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storefront Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter', [HomeController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/store/switch', StoreSwitchController::class)->name('store.switch');

Route::get('/shop', [CatalogController::class, 'index'])->name('shop.index');
Route::get('/categories/{category}', [CatalogController::class, 'category'])->name('categories.show');
Route::get('/deals', [CatalogController::class, 'deals'])->name('deals.index');
Route::get('/offers', [CatalogController::class, 'bundles'])->name('offers.index');
Route::get('/bundles', [CatalogController::class, 'bundles'])->name('bundles.index');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('products.show');

// Cart & Zone selection (works for both guests & authenticated customers)
Route::prefix('cart')->name('cart.')->group(function (): void {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::post('/bundle/{bundle}', [CartController::class, 'addBundle'])->name('add-bundle');
    Route::patch('/items/{item}', [CartController::class, 'update'])->name('update');
    Route::delete('/items/{item}', [CartController::class, 'remove'])->name('remove');
    Route::post('/coupon', [CartController::class, 'applyCoupon'])->name('coupon.apply');
    Route::delete('/coupon', [CartController::class, 'removeCoupon'])->name('coupon.remove');
    Route::post('/zone', [CartController::class, 'setZone'])->name('zone.set');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');
});

/*
|--------------------------------------------------------------------------
| Customer Account & Checkout Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function (): void {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::post('/products/{product}/reviews', [CatalogController::class, 'storeReview'])->name('products.reviews.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder');

    Route::prefix('account')->name('account.')->group(function (): void {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::patch('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
        Route::delete('/addresses/{address}', [AccountController::class, 'destroyAddress'])->name('addresses.destroy');
        Route::post('/wishlist/{product}', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
        Route::post('/tickets', [AccountController::class, 'storeTicket'])->name('tickets.store');
        Route::post('/notifications/read', [AccountController::class, 'markNotificationsRead'])->name('notifications.read');
    });
});

/*
|--------------------------------------------------------------------------
| QuickMan Admin Command Center
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products & Inventory
    Route::get('/products/export', [AdminProductController::class, 'export'])->name('products.export');
    Route::post('/products/{product}/stock', [AdminProductController::class, 'adjustStock'])->name('products.stock');
    Route::post('/products/{product}/toggle', [AdminProductController::class, 'toggleActive'])->name('products.toggle');
    Route::resource('products', AdminProductController::class)->except(['show']);

    // Categories, Brands & Grouped Offers (bundles)
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('brands', BrandController::class)->only(['index', 'store', 'destroy']);
    Route::post('/bundles/{bundle}/toggle', [BundleController::class, 'toggle'])->name('bundles.toggle');
    Route::resource('bundles', BundleController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);

    // Orders & Dispatch
    Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/rider', [AdminOrderController::class, 'assignRider'])->name('orders.rider');
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);

    // Customers & QuickWallet
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/{customer}/toggle-active', [CustomerController::class, 'toggleActive'])->name('customers.toggle-active');
    Route::post('/customers/{customer}/toggle-quickpass', [CustomerController::class, 'toggleQuickPass'])->name('customers.toggle-quickpass');
    Route::post('/customers/{customer}/wallet', [CustomerController::class, 'adjustWallet'])->name('customers.wallet');

    // Promotions & Banners
    Route::post('/coupons/{coupon}/toggle', [CouponController::class, 'toggle'])->name('coupons.toggle');
    Route::resource('coupons', CouponController::class)->only(['index', 'store', 'destroy']);

    Route::post('/banners/{banner}/toggle', [BannerController::class, 'toggle'])->name('banners.toggle');
    Route::resource('banners', BannerController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);

    // QuickHub Zones & Slots
    Route::post('/zones/generate-slots', [ZoneController::class, 'generateSlots'])->name('zones.generate-slots');
    Route::post('/zones/{zone}/toggle', [ZoneController::class, 'toggle'])->name('zones.toggle');
    Route::resource('zones', ZoneController::class)->only(['index', 'store']);

    // Reviews Moderation
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/toggle', [ReviewController::class, 'toggleApprove'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Support Tickets
    Route::get('/tickets', [SupportTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [SupportTicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('tickets.reply');

    // Stores & Platform Settings (super admin)
    Route::post('/stores/switch', [AdminStoreController::class, 'switch'])->name('stores.switch');
    Route::resource('stores', AdminStoreController::class)->only(['index', 'update']);

    // Staff, Audit Logs & Settings
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff/{user}/role', [StaffController::class, 'updateRole'])->name('staff.role');
    Route::get('/audit-logs', [StaffController::class, 'auditLogs'])->name('audit-logs.index');
    Route::get('/settings', [StaffController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [StaffController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/clear-cache', [StaffController::class, 'clearCache'])->name('settings.clear-cache');
});
