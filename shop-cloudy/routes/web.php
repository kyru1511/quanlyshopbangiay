<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\CartController;

// Route cho trang chủ khách hàng
Route::get('/', [HomeController::class, 'index'])->name('home');
// Trang chi tiết sản phẩm
Route::get('/san-pham/{id}', [HomeController::class, 'show'])->name('product.detail');

// Nhóm Route cho Hồ sơ cá nhân (Profile)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Trạm trung chuyển xử lý đường dẫn mặc định của Breeze
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->role == 1) {
        return redirect()->route('admin.dashboard'); // Nếu là Admin thì vào trang quản trị
    }
    return redirect()->route('home'); // Nếu là khách thì ra trang chủ
})->middleware(['auth'])->name('dashboard');

// Nhóm Route dành riêng cho Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Quản lý Sản phẩm
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::post('/products/{id}/update', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // Quản lý Slider
    Route::get('/sliders', [SliderController::class, 'index'])->name('admin.sliders.index');
    Route::get('/sliders/create', [SliderController::class, 'create'])->name('admin.sliders.create');
    Route::post('/sliders/store', [SliderController::class, 'store'])->name('admin.sliders.store');
    Route::delete('/sliders/{id}', [SliderController::class, 'destroy'])->name('admin.sliders.destroy');

    // Quản lý Danh mục & Thương hiệu
    Route::resource('categories', CategoryController::class)->names('admin.categories');
    Route::resource('brands', BrandController::class)->names('admin.brands');
});
    // Nhóm Route Giỏ hàng
    Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/them-vao-gio/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/xoa-khoi-gio/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/thanh-toan', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/dat-hang', [CartController::class, 'placeOrder'])->name('cart.placeOrder');

require __DIR__.'/auth.php';