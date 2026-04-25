<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/search', [\App\Http\Controllers\SearchController::class, 'index'])->name('search.results');
Route::get('/api/search', [\App\Http\Controllers\SearchController::class, 'search'])->name('api.search');
Route::get('/medicine/{id}', [\App\Http\Controllers\MedicineController::class, 'show'])->name('medicines.show');
Route::get('/category/{slug}', [\App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{id}', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [\App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('/order', [\App\Http\Controllers\OrderController::class, 'store'])->name('order.store')->middleware('auth');
Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index')->middleware('auth');
Route::get('/order/{id}', [\App\Http\Controllers\OrderController::class, 'show'])->name('order.show')->middleware('auth');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('manufacturers', \App\Http\Controllers\Admin\ManufacturerController::class);
        Route::resource('medicines', \App\Http\Controllers\Admin\MedicineController::class);
        Route::resource('pharmacies', \App\Http\Controllers\Admin\PharmacyController::class);
        Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
    });

    // Pharmacy Admin Routes
    Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
        Route::get('/inventory', [\App\Http\Controllers\Pharmacy\InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory', [\App\Http\Controllers\Pharmacy\InventoryController::class, 'store'])->name('inventory.store');
        Route::delete('/inventory/{id}', [\App\Http\Controllers\Pharmacy\InventoryController::class, 'destroy'])->name('inventory.destroy');

        Route::get('/orders', [\App\Http\Controllers\Pharmacy\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [\App\Http\Controllers\Pharmacy\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [\App\Http\Controllers\Pharmacy\OrderController::class, 'updateStatus'])->name('orders.update-status');
    });
});

require __DIR__.'/auth.php';
