<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Frontend\MemberController;
use App\Http\Controllers\Frontend\BloglistController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\MailController;
use App\Models\Rate;

Route::get('/', function () {
    return view('welcome');
});


// Member
Route::group([
    'namespace' => 'Frontend'
], function() {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // Register
    Route::get('/member/register', [MemberController::class, 'showRegister'])->name('member.showRegister');
    Route::post('/member/register', [MemberController::class, 'register'])->name('member.register');

    // Login
    Route::get('/member/login', [MemberController::class, 'showLogin'])->name('member.showLogin');
    Route::post('/member/login', [MemberController::class, 'login'])->name('member.login');
    Route::get('/member/logout', [MemberController::class, 'logout'])->name('member.logout');

    // blog
    Route::get('/blog/list', [BloglistController::class, 'index'])->name('blog.list.index');
    Route::get('/blog-single/{id}', [BloglistController::class, 'show'])->name('blog.single');
    Route::post('/blog/rate/ajax', [BloglistController::class, 'rate'])->name('blog.rate');
    Route::post('/blog/comment/ajax', [BloglistController::class, 'comment'])->name('blog.comment');
    Route::post('/blog/repcomment/ajax', [BloglistController::class, 'repComment'])->name('blog.repComment');

    // account
    Route::get('/account', [MemberController::class, 'edit'])->name('account.edit');
    Route::put('/account', [MemberController::class, 'update'])->name('account.update');

    // product
    Route::get('/my-product', [ProductController::class, 'index'])->name('account.my-product');
    Route::get('/add-product', [ProductController::class, 'create'])->name('account.add-product');
    Route::post('/add-product', [ProductController::class, 'store'])->name('product.store');
    Route::get('/edit-product/{id}', [ProductController::class, 'edit'])->name('account.edit-product');
    Route::put('/edit-product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/delete-product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    Route::get('/index', [ProductController::class, 'show'])->name('product.home');
    Route::get('/product/detail/{id}', [ProductController::class, 'productDetail'])->name('product.detail');

    Route::post('/product/add/ajax', [ProductController::class, 'addToCart'])->name('product.add');

    Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
    Route::post('/cart/add/ajax', [ProductController::class, 'addCart'])->name('cart.add');
    Route::post('/cart/delete/ajax', [ProductController::class, 'delCart'])->name('cart.delete');
    Route::post('/cart/remove/ajax', [ProductController::class, 'removeCart'])->name('cart.remove');

    // checkout
    Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [RegisterController::class, 'create'])->name('checkout.register');
    Route::post('/checkout', [MailController::class, 'sendMail'])->name('checkout.sendmail');

    // search
    Route::post('/search', [SearchController::class, 'search'])->name('search');
    Route::get('/search-advanced', [SearchController::class, 'searchAdvanced'])->name('search.advanced');
    Route::post('/search/ajax', [SearchController::class, 'searchPrice'])->name('search.price');
});

// Admin
Auth::routes();

Route::group([
    'namespace' => 'Admin',
    'middleware' => ['admin']
], function() {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    //user
    Route::get('/user/list', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');

    //country
    Route::get('/country', [CountryController::class, 'index'])->name('country.index');
    Route::get('/country/add', [CountryController::class, 'create'])->name('country.create');
    Route::post('/country/add', [CountryController::class, 'store'])->name('country.store');
    Route::delete('/country/{id}', [CountryController::class, 'destroy'])->name('country.destroy');

    //blog
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/add', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/blog/add', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/edit/{id}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');

    //category
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/add', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/category/add', [CategoryController::class, 'insert'])->name('category.insert');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    //brand
    Route::get('/brand', [BrandController::class, 'index'])->name('brand.index');
    Route::get('/brand/add', [BrandController::class, 'create'])->name('brand.create');
    Route::post('/brand/add', [BrandController::class, 'insert'])->name('brand.insert');
    Route::delete('/brand/{id}', [BrandController::class, 'destroy'])->name('brand.destroy');
});








