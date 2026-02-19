<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/welcome', [App\Http\Controllers\NewController::class, 'welcome'])->name('welcome');
Route::get('/', [App\Http\Controllers\WhyController::class, 'why'])->name('why');
Route::get('/catalog', [App\Http\Controllers\CatalogController::class, 'catalog'])->name('catalog');
Route::get('/map', [App\Http\Controllers\MapController::class, 'map'])->name('map');
Route::post('/sendFeedback', [App\Http\Controllers\MapController::class, 'sendFeedback'])->name('sendFeedback');
Route::get('/product/{id}', [App\Http\Controllers\ProductController::class, 'product'])->name('product');
Route::get('/cart', [App\Http\Controllers\CartController::class, 'cart'])->name('cart');
Route::post('/buscket', [App\Http\Controllers\CartController::class, 'add'])->name('add_buscket');
Route::post('/remove', [App\Http\Controllers\CartController::class, 'remove'])->name('remove');
Route::post('/remove_add', [App\Http\Controllers\CartController::class, 'remove_add'])->name('remove_add');
Route::get('/add_product', [App\Http\Controllers\AddProductController::class, 'add_product'])->name('add_product');
Route::post('/add_img', [App\Http\Controllers\AddProductController::class, 'img'])->name('img');
Route::get('/orders', [App\Http\Controllers\OrdersController::class, 'orders'])->name('orders');
Route::get('/add_order', [App\Http\Controllers\CartController::class, 'add_order'])->name('add_order');


