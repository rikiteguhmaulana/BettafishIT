<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\XenditCallbackController;
use App\Http\Controllers\ShippingController;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Admin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products/{categorySlug?}', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/check-voucher', [ProductController::class, 'checkVoucher'])->name('products.checkVoucher');
Route::get('/product/{slug}/slots', [ProductController::class, 'getSlotStatus'])->name('products.getSlotStatus'); // API for live status
Route::get('/gallery', [App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/tracking', [TrackingController::class, 'track'])->name('tracking.track');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// Footer Terms & Conditions Pages
Route::prefix('syarat-ketentuan')->name('terms.')->group(function () {
    Route::get('/kebijakan-produk', [PageController::class, 'productPolicy'])->name('product-policy');
    Route::get('/pengiriman-risiko', [PageController::class, 'shippingPolicy'])->name('shipping-policy');
    Route::get('/pengembalian-refund', [PageController::class, 'refundPolicy'])->name('refund-policy');
    Route::get('/hak-kewajiban', [PageController::class, 'userRights'])->name('user-rights');
});
// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Google OAuth Routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');

// OTP Verification Routes (user harus login tapi belum tentu verified)
Route::middleware('auth')->group(function () {
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('verify.otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp.submit');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Cart & Checkout (Auth + Verified Required)
Route::middleware(['auth', 'verified.otp'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/check-voucher', [CheckoutController::class, 'checkVoucher'])->name('checkout.checkVoucher');

    // Shipping / Wilayah API
    Route::get('/shipping/provinces', [ShippingController::class, 'getProvinces'])->name('shipping.provinces');
    Route::get('/shipping/cities/{provinceId}', [ShippingController::class, 'getCities'])->name('shipping.cities');
    Route::get('/shipping/districts/{cityId}', [ShippingController::class, 'getDistricts'])->name('shipping.districts');
    Route::get('/shipping/villages/{districtId}', [ShippingController::class, 'getVillages'])->name('shipping.villages');
    Route::post('/shipping/calculate', [ShippingController::class, 'calculateCost'])->name('shipping.calculateCost');


    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/print', [OrderController::class, 'print'])->name('orders.print');
    Route::post('/orders/{id}/check-payment', [OrderController::class, 'checkPaymentStatus'])->name('orders.checkPaymentStatus');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{id}/complete', [OrderController::class, 'complete'])->name('orders.complete');
    Route::get('/orders/{id}/pay', [OrderController::class, 'pay'])->name('orders.pay');
});

// Xendit Callback (Moved to api.php)

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', Admin\ProductController::class);
    Route::resource('users', Admin\UserController::class);
    Route::resource('categories', Admin\CategoryController::class);

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/print', [Admin\OrderController::class, 'print'])->name('orders.print');
    Route::post('/orders/{id}/cancel', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::put('/orders/{id}/resi', [Admin\OrderController::class, 'updateResi'])->name('orders.updateResi');
    Route::resource('galleries', Admin\GalleryController::class);
    Route::put('/orders/{id}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Live Product Slot Management
    Route::post('products/{product}/reset-slot/{slotNumber}', [Admin\ProductController::class, 'resetSlot'])->name('products.resetSlot');
    Route::post('products/{product}/reset-all-slots', [Admin\ProductController::class, 'resetAllSlots'])->name('products.resetAllSlots');
    Route::post('products/{product}/archive', [Admin\ProductController::class, 'archive'])->name('products.archive');
    Route::post('products/{product}/restore', [Admin\ProductController::class, 'restore'])->name('products.restore');

    Route::resource('vouchers', Admin\VoucherController::class);
    Route::resource('expenses', Admin\ExpenseController::class);

    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'editAdmin'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'updateAdmin'])->name('profile.update');

    // Sales Reports
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/excel', [Admin\ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/export/pdf', [Admin\ReportController::class, 'exportPdf'])->name('reports.export.pdf');
});
