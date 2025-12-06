<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WishlistController;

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


Auth::routes();


Route::middleware(['auth'])->group(function () {

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{productId}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ], function () {

    Route::get('/user', [App\Http\Controllers\UserController::class, 'index'])->name('user.index');
    Route::get('/user/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/update', [App\Http\Controllers\UserController::class, 'update'])->name('user.update');
    Route::get('/user/change-password', [App\Http\Controllers\UserController::class, 'changePassword'])->name('user.changePassword');
    Route::post('/user/change-password', [App\Http\Controllers\UserController::class, 'changePassword'])->name('user.changePassword');
    Route::group([
        'middleware' => ['is_admin', 'auth'],
        'prefix' => 'admin',
    ], function () {
        Route::get('dashboard', [\App\Http\Controllers\Admin\AdminContrller::class, 'index'])->name('dashboard');
        Route::resource('/categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('/products', \App\Http\Controllers\Admin\ProductController::class);
    });

//    Route::get('/', function () {
//        return view('welcome');
//    });

    Route::get('/', [\App\Http\Controllers\websiteController::class, 'index']);
    Route::get('/categories', [\App\Http\Controllers\websiteController::class, 'getCategories'])->name('get_categories');
    Route::get('/category/{slug}', [\App\Http\Controllers\websiteController::class, 'getCategoryBySlug'])->name('get_category_slug');
    Route::get('/category/{category_slug}/{product_slug}', [\App\Http\Controllers\websiteController::class, 'getProductBySlug'])->name('get_product_slug');
    Route::post('/product/add_to_cart', [\App\Http\Controllers\AddToCartController::class, 'addToCart'])->name('product.addToCart');


    Route::group([
        'middleware' => ['auth']
    ], function () {
        Route::get('cart',[\App\Http\Controllers\AddToCartController::class,'index'])->name('cart.index');
        Route::delete('cart/destroy/{id}',[\App\Http\Controllers\AddToCartController::class,'destroy'])->name('cart.destroy');
        Route::post('cart/update',[\App\Http\Controllers\AddToCartController::class,'update'])->name('cart.update');
        //add a controller named :wishlist
        Route::get('wishlist',[\App\Http\Controllers\WishlistController::class,'index'])->name('wishlist.index');
        
        Route::get('checkout/',[\App\Http\Controllers\CheckOutController::class,'index'])->name('checkout.index');
    });

});







