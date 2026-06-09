<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminRentalController;
use App\Http\Controllers\BuyerCartController;
use App\Http\Controllers\BuyerRentalController;
use Illuminate\Support\Facades\Route;

// Landing page for guests, dashboard redirect for authenticated users
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.products.index')
            : redirect()->route('buyer.catalog');
    }
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // CRUD Products
        Route::resource('products', AdminProductController::class)->except(['show']);
        
        // Rental Management & Approvals
        Route::get('/rentals', [AdminRentalController::class, 'index'])->name('rentals.index');
        Route::post('/rentals/{peminjaman}/approve', [AdminRentalController::class, 'approve'])->name('rentals.approve');
        Route::post('/rentals/{peminjaman}/reject', [AdminRentalController::class, 'reject'])->name('rentals.reject');

        // Reporting
        Route::get('/reports', [AdminRentalController::class, 'report'])->name('reports.index');
    });

    // Buyer Routes
    Route::middleware('role:pembeli')->name('buyer.')->group(function () {
        // Catalog
        Route::get('/catalog', [BuyerRentalController::class, 'catalog'])->name('catalog');
        
        // Cart
        Route::get('/cart', [BuyerCartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{product}', [BuyerCartController::class, 'add'])->name('cart.add');
        Route::post('/cart/update/{item}', [BuyerCartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/delete/{item}', [BuyerCartController::class, 'delete'])->name('cart.delete');
        Route::post('/cart/checkout', [BuyerCartController::class, 'checkout'])->name('cart.checkout');

        // My Rentals
        Route::get('/rentals', [BuyerRentalController::class, 'rentals'])->name('rentals.index');
        Route::get('/rentals/{peminjaman}/download/{product}', [BuyerRentalController::class, 'download'])->name('rentals.download');
    });
});
