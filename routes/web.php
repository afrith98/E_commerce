<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ProductController::class, 'dashboard_show'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// products and admin route
Route::middleware(['role:admin'])->group(function () {
    Route::get('/add-product', [ProductController::class, 'index'])->name('product.show');
    Route::post('/add-product', [ProductController::class, 'store'])->name('product.store');
    // Route::get('/view-product', [ProductController::class, 'show'])->name('product.view');
     Route::delete('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');

       Route::get('/edit-product', [ProductController::class, 'edit'])->name('product.edit');
       Route::post('/product/update/{product}', [ProductController::class, 'update'])->name('product.update');

});

// cart routes
Route::middleware(['role:customer'])->group(function (){
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/clear-cart', [CartController::class, 'clearCart'])->name('cart.clear');
});
    require __DIR__.'/auth.php';
    