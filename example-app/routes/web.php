<?php

use Illuminate\Support\Facades\Route;

// Kéo các Controller Frontend
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\ProductController as SanphamController;
use App\Http\Controllers\frontend\ContactController as LienheController;

// Kéo các Controller Backend
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\ProductController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\BrandController;
use App\Http\Controllers\backend\BannerController;
use App\Http\Controllers\backend\ContactController;
use App\Http\Controllers\backend\MenuController;
use App\Http\Controllers\backend\OrderController;
use App\Http\Controllers\backend\PostController;
use App\Http\Controllers\backend\TopicController;
use App\Http\Controllers\backend\UserController;

// ==========================================
// ĐƯỜNG DẪN TRANG NGƯỜI DÙNG (FRONTEND)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('site.home');
Route::get('san-pham', [SanphamController::class, 'index'])->name('site.product.index');
Route::get('san-pham/{slug}', [SanphamController::class, 'detail'])->name('site.product.detail');
Route::get('lien-he', [LienheController::class, 'index'])->name('site.contact.index');
Route::post('lien-he', [LienheController::class, 'store'])->name('site.contact.store');

// ==========================================
// ĐƯỜNG DẪN TRANG QUẢN TRỊ (BACKEND)
// ==========================================
Route::prefix('admin')->group(function () {
    
    // Trang chủ Admin
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // 1. Quản lý Sản phẩm
    Route::prefix('product')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('backend.product.index');
        Route::get('trash', [ProductController::class, 'trash'])->name('backend.product.trash');
        Route::get('create', [ProductController::class, 'create'])->name('admin.product.create');
        Route::post('store', [ProductController::class, 'store'])->name('admin.product.store');
        Route::get('edit/{id}', [ProductController::class, 'edit'])->name('admin.product.edit');
        Route::put('update/{id}', [ProductController::class, 'update'])->name('admin.product.update');
        Route::delete('delete/{id}', [ProductController::class, 'delete'])->name('admin.product.delete');
    });

    // 2. Quản lý Danh mục
    Route::prefix('category')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('backend.category.index');
        Route::get('trash', [CategoryController::class, 'trash'])->name('backend.category.trash');
        Route::get('create', [CategoryController::class, 'create'])->name('admin.category.create');
        Route::post('store', [CategoryController::class, 'store'])->name('admin.category.store');
        Route::get('edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');
        Route::put('update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
        Route::delete('delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');
    });

    // 3. Quản lý Thương hiệu
    Route::prefix('brand')->group(function () {
        Route::get('/', [BrandController::class, 'index'])->name('backend.brand.index');
        Route::get('trash', [BrandController::class, 'trash'])->name('backend.brand.trash');
        Route::get('create', [BrandController::class, 'create'])->name('admin.brand.create');
        Route::post('store', [BrandController::class, 'store'])->name('admin.brand.store');
        Route::get('edit/{id}', [BrandController::class, 'edit'])->name('admin.brand.edit');
        Route::put('update/{id}', [BrandController::class, 'update'])->name('admin.brand.update');
        Route::delete('delete/{id}', [BrandController::class, 'delete'])->name('admin.brand.delete');
    });

    // 4. Quản lý Banner
    Route::prefix('banner')->group(function () {
        Route::get('/', [BannerController::class, 'index'])->name('backend.banner.index');
        Route::get('trash', [BannerController::class, 'trash'])->name('backend.banner.trash');
        Route::get('create', [BannerController::class, 'create'])->name('admin.banner.create');
        Route::post('store', [BannerController::class, 'store'])->name('admin.banner.store');
        Route::get('edit/{id}', [BannerController::class, 'edit'])->name('admin.banner.edit');
        Route::put('update/{id}', [BannerController::class, 'update'])->name('admin.banner.update');
        Route::delete('delete/{id}', [BannerController::class, 'delete'])->name('admin.banner.delete');
    });

    // 5. Quản lý Chủ đề bài viết
    Route::prefix('topic')->group(function () {
        Route::get('/', [TopicController::class, 'index'])->name('backend.topic.index');
        Route::get('trash', [TopicController::class, 'trash'])->name('backend.topic.trash');
        Route::get('create', [TopicController::class, 'create'])->name('admin.topic.create');
        Route::post('store', [TopicController::class, 'store'])->name('admin.topic.store');
        Route::get('edit/{id}', [TopicController::class, 'edit'])->name('admin.topic.edit');
        Route::put('update/{id}', [TopicController::class, 'update'])->name('admin.topic.update');
        Route::delete('delete/{id}', [TopicController::class, 'delete'])->name('admin.topic.delete');
    });

    // 6. Quản lý Bài viết
    Route::prefix('post')->group(function () {
        Route::get('/', [PostController::class, 'index'])->name('backend.post.index');
        Route::get('trash', [PostController::class, 'trash'])->name('backend.post.trash');
        Route::get('create', [PostController::class, 'create'])->name('admin.post.create');
        Route::post('store', [PostController::class, 'store'])->name('admin.post.store');
        Route::get('edit/{id}', [PostController::class, 'edit'])->name('admin.post.edit');
        Route::put('update/{id}', [PostController::class, 'update'])->name('admin.post.update');
        Route::delete('delete/{id}', [PostController::class, 'delete'])->name('admin.post.delete');
    });

    // 7. Quản lý Menu
    Route::prefix('menu')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('backend.menu.index');
        Route::get('trash', [MenuController::class, 'trash'])->name('backend.menu.trash');
        Route::get('create', [MenuController::class, 'create'])->name('admin.menu.create');
        Route::post('store', [MenuController::class, 'store'])->name('admin.menu.store');
        Route::get('edit/{id}', [MenuController::class, 'edit'])->name('admin.menu.edit');
        Route::put('update/{id}', [MenuController::class, 'update'])->name('admin.menu.update');
        Route::delete('delete/{id}', [MenuController::class, 'delete'])->name('admin.menu.delete');
    });

    // 8. Quản lý Đơn hàng
    Route::prefix('order')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('backend.order.index');
        Route::get('trash', [OrderController::class, 'trash'])->name('backend.order.trash');
        Route::get('show/{id}', [OrderController::class, 'show'])->name('admin.order.show'); // Xem chi tiết
        Route::put('update/{id}', [OrderController::class, 'update'])->name('admin.order.update');
        Route::delete('delete/{id}', [OrderController::class, 'delete'])->name('admin.order.delete');
    });

    // 9. Quản lý Liên hệ
    Route::prefix('contact')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('backend.contact.index');
        Route::get('trash', [ContactController::class, 'trash'])->name('backend.contact.trash');
        Route::get('show/{id}', [ContactController::class, 'show'])->name('admin.contact.show'); // Trả lời liên hệ
        Route::put('update/{id}', [ContactController::class, 'update'])->name('admin.contact.update');
        Route::delete('delete/{id}', [ContactController::class, 'delete'])->name('admin.contact.delete');
    });

    // 10. Quản lý Thành viên
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('backend.user.index');
        Route::get('trash', [UserController::class, 'trash'])->name('backend.user.trash');
        Route::get('create', [UserController::class, 'create'])->name('admin.user.create');
        Route::post('store', [UserController::class, 'store'])->name('admin.user.store');
        Route::get('edit/{id}', [UserController::class, 'edit'])->name('admin.user.edit');
        Route::put('update/{id}', [UserController::class, 'update'])->name('admin.user.update');
        Route::delete('delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
    });
});