<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BlogController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\MemberController;
use App\Http\Controllers\Frontend\BlogController as FeBlogController;
use App\Http\Controllers\Frontend\ProductController as FeProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Frontend\CheckoutController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/member/register', [MemberController::class, 'showRegister'])->name('member.register');
Route::post('/member/register', [MemberController::class, 'postRegister']);

Route::get('/member/login', [MemberController::class, 'showLogin'])->name('member.login');
Route::post('/member/login', [MemberController::class, 'login']);
Route::get('/member/logout', [MemberController::class, 'logout'])->name('member.logout');

Route::get('/blog', [FeBlogController::class, 'index'])->name('fe.blog.index');
Route::get('/blog/detail/{id}', [FeBlogController::class, 'detail'])->name('fe.blog.detail');

Route::post('/blog/rate', [FeBlogController::class, 'rate'])->name('fe.blog.rate');

Route::post('/blog/cmt', [FeBlogController::class, 'comment'])->name('fe.blog.cmt');

Route::get('/product/detail/{id}', [FeProductController::class, 'detail'])->name('product.detail');

// Tìm kiếm sản phẩm theo tên
Route::get('/search', [FeProductController::class, 'search'])->name('product.search');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

// Hiển thị và cập nhật giỏ hàng
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

// Đặt hàng và gửi mail
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'order'])->name('checkout.order');

Route::middleware(['member'])->group(function () {
    Route::get('/account/update', [MemberController::class, 'showAccount'])->name('account.update');
    Route::post('/account/update', [MemberController::class, 'updateAccount'])->name('account.update.post');
    
    Route::get('/account/my-product', [FeProductController::class, 'myProduct'])->name('account.my-product');

    Route::get('/account/add-product', [FeProductController::class, 'create'])->name('account.add-product');
    Route::post('/account/add-product', [FeProductController::class, 'store'])->name('account.add-product.post');

    Route::get('/account/edit-product/{id}', [FeProductController::class, 'edit'])->name('account.edit-product');
    Route::post('/account/edit-product/{id}', [FeProductController::class, 'update'])->name('account.edit-product.post');

    Route::get('/account/delete-product/{id}', [FeProductController::class, 'delete'])->name('account.delete-product');

    Route::get('/send-mail', [MailController::class, 'index'])->name('send.mail');

});

Auth::routes();

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/user/profile', [UserController::class, 'profile'])->name('admin.profile');
    Route::post('/user/profile', [UserController::class, 'update'])->name('admin.profile.update');

    Route::get('/country', [CountryController::class, 'index'])->name('admin.country.index');
    Route::get('/country/create', [CountryController::class, 'create'])->name('admin.country.create');
    Route::post('/country/store', [CountryController::class, 'store'])->name('admin.country.store');
    Route::get('/country/delete/{id}', [CountryController::class, 'delete'])->name('admin.country.delete');

    Route::get('/category', [CategoryController::class, 'index'])->name('admin.category.index');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('admin.category.create');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('/category/delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');

    Route::get('/brand', [BrandController::class, 'index'])->name('admin.brand.index');
    Route::get('/brand/create', [BrandController::class, 'create'])->name('admin.brand.create');
    Route::post('/brand/store', [BrandController::class, 'store'])->name('admin.brand.store');
    Route::get('/brand/delete/{id}', [BrandController::class, 'delete'])->name('admin.brand.delete');

    Route::get('/blog', [BlogController::class, 'index'])->name('admin.blog.index');
    Route::get('/blog/create', [BlogController::class, 'create'])->name('admin.blog.create');
    Route::post('/blog/store', [BlogController::class, 'store'])->name('admin.blog.store');
    Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('admin.blog.edit');
    Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('admin.blog.update');
    Route::get('/blog/delete/{id}', [BlogController::class, 'delete'])->name('admin.blog.delete');
});
