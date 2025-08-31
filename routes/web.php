<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\UserDashboardController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Static Pages Routes
Route::get('/about', [\App\Http\Controllers\Frontend\PageController::class, 'about'])->name('about');
Route::get('/contact', [\App\Http\Controllers\Frontend\PageController::class, 'contact'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\Frontend\PageController::class, 'submitContact'])->name('contact.submit');

// Shop Routes
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('shop.product');
Route::post('/product/{id}/review', [ShopController::class, 'storeReview'])->name('shop.review')->middleware('auth');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::get('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Checkout Routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/states', [CheckoutController::class, 'getStates'])->name('checkout.states');
    
    // Wishlist Routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::get('/wishlist/move-to-cart/{id}', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');
    
    // User Dashboard Routes
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/orders', [UserDashboardController::class, 'orders'])->name('user.orders');
    Route::get('/user/orders/{order}', [UserDashboardController::class, 'orderShow'])->name('user.orders.show');
    Route::get('/user/reviews', [UserDashboardController::class, 'reviews'])->name('user.reviews');
    Route::get('/user/profile/edit', [UserDashboardController::class, 'profileEdit'])->name('user.profile.edit');
    Route::post('/user/profile/update', [UserDashboardController::class, 'profileUpdate'])->name('user.profile.update');
    Route::get('/user/states/{country}', [UserDashboardController::class, 'getStatesByCountry'])->name('user.states.by.country');
    
    // User Notifications Routes
    Route::get('/user/notifications', [\App\Http\Controllers\Frontend\UserNotificationController::class, 'index'])->name('user.notifications');
    Route::get('/notifications/mark-read/{notification}', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::get('/user/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('user.notifications.mark-all-read');
});

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Admin Category Routes
    Route::get('/categories/trashed', [AdminCategoryController::class, 'trashed'])->name('categories.trashed');
    Route::post('/categories/{id}/restore', [AdminCategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('/categories/{id}/force-delete', [AdminCategoryController::class, 'forceDelete'])->name('categories.force-delete');
    Route::resource('categories', AdminCategoryController::class);
    
    // Admin Product Routes
    Route::get('/products/trashed', [AdminProductController::class, 'trashed'])->name('products.trashed');
    Route::post('/products/{id}/restore', [AdminProductController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{id}/force-delete', [AdminProductController::class, 'forceDelete'])->name('products.force-delete');
    Route::delete('/products/images/{id}', [AdminProductController::class, 'deleteImage'])->name('products.images.delete');
    Route::resource('products', AdminProductController::class);
    
    // Admin Order Routes
    Route::resource('orders', AdminOrderController::class)->except(['create', 'store', 'edit']);
    
    // Admin User Routes
    Route::get('/users/trashed', [AdminUserController::class, 'trashed'])->name('users.trashed');
    Route::post('/users/{id}/restore', [AdminUserController::class, 'restore'])->name('users.restore');
    Route::delete('/users/{id}/force-delete', [AdminUserController::class, 'forceDelete'])->name('users.force-delete');
    Route::resource('users', AdminUserController::class);
    
    // Admin Coupon Routes
    Route::get('/coupons/trashed', [AdminCouponController::class, 'trashed'])->name('coupons.trashed');
    Route::post('/coupons/{id}/restore', [AdminCouponController::class, 'restore'])->name('coupons.restore');
    Route::delete('/coupons/{id}/force-delete', [AdminCouponController::class, 'forceDelete'])->name('coupons.force-delete');
    Route::resource('coupons', AdminCouponController::class);
    
    // Admin Slider Routes
    Route::resource('sliders', AdminSliderController::class);
    
    // Admin Countries Routes
    Route::resource('countries', \App\Http\Controllers\Admin\CountryController::class);
    
    // Admin States Routes
    Route::resource('states', \App\Http\Controllers\Admin\StateController::class);
    
    // Admin Inventory Routes
    Route::get('/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/update', [\App\Http\Controllers\Admin\InventoryController::class, 'update'])->name('inventory.update');
    
    // Admin Shipping Method Routes
    Route::get('/shipping_methods/trashed', [\App\Http\Controllers\Admin\ShippingMethodController::class, 'trashed'])->name('shipping_methods.trashed');
    Route::post('/shipping_methods/{id}/restore', [\App\Http\Controllers\Admin\ShippingMethodController::class, 'restore'])->name('shipping_methods.restore');
    Route::delete('/shipping_methods/{id}/force-delete', [\App\Http\Controllers\Admin\ShippingMethodController::class, 'forceDelete'])->name('shipping_methods.force-delete');
    Route::resource('shipping_methods', \App\Http\Controllers\Admin\ShippingMethodController::class);
    
    // Admin Payment Method Routes
    Route::get('/payment_methods/trashed', [\App\Http\Controllers\Admin\PaymentMethodController::class, 'trashed'])->name('payment_methods.trashed');
    Route::post('/payment_methods/{id}/restore', [\App\Http\Controllers\Admin\PaymentMethodController::class, 'restore'])->name('payment_methods.restore');
    Route::delete('/payment_methods/{id}/force-delete', [\App\Http\Controllers\Admin\PaymentMethodController::class, 'forceDelete'])->name('payment_methods.force-delete');
    Route::resource('payment_methods', \App\Http\Controllers\Admin\PaymentMethodController::class);
    
    // Admin Tag Routes
    Route::get('/tags/trashed', [\App\Http\Controllers\Admin\TagController::class, 'trashed'])->name('tags.trashed');
    Route::post('/tags/{id}/restore', [\App\Http\Controllers\Admin\TagController::class, 'restore'])->name('tags.restore');
    Route::delete('/tags/{id}/force-delete', [\App\Http\Controllers\Admin\TagController::class, 'forceDelete'])->name('tags.force-delete');
    Route::resource('tags', \App\Http\Controllers\Admin\TagController::class);
    
    // Admin Review Routes
    Route::get('/reviews/pending', [\App\Http\Controllers\Admin\ReviewController::class, 'pending'])->name('reviews.pending');
    Route::post('/reviews/{id}/approve', [\App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('/reviews/{id}/reject', [\App\Http\Controllers\Admin\ReviewController::class, 'reject'])->name('reviews.reject');
    Route::get('/reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    
    // Admin Refund Routes
    Route::get('/orders/{order}/refund', [\App\Http\Controllers\Admin\RefundController::class, 'create'])->name('refunds.create');
    Route::post('/orders/{order}/refund', [\App\Http\Controllers\Admin\RefundController::class, 'store'])->name('refunds.store');
    Route::get('/refunds/{refund}', [\App\Http\Controllers\Admin\RefundController::class, 'show'])->name('refunds.show');
    
    // Admin Notifications Routes
    Route::get('/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/mark-read/{notification}', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::get('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
});

// Breeze Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';