<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// ------------------------
// Admin Controllers
// ------------------------
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\VaccinationController as AdminVaccinationController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\ExpenseController;

// ------------------------
// User Controllers
// ------------------------
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\MpesaCallbackController;
use App\Http\Controllers\User\VaccinationController as UserVaccinationController;
use App\Http\Controllers\PublicOrderController;

// ------------------------
// Auth Controllers
// ------------------------
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

// ------------------------
// LANDING PAGE & AUTH ROUTES
// ------------------------
Route::get('/', function () {
    return view('landing'); // Landing page
})->name('landing');

Route::get('/place-order', [PublicOrderController::class, 'catalog'])->name('orders.catalog');
Route::post('/place-order/cart', [PublicOrderController::class, 'updateCart'])->name('orders.cart.update');
Route::get('/place-order/checkout', [PublicOrderController::class, 'checkout'])->name('orders.checkout');
Route::post('/place-order/checkout', [PublicOrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.checkout.store');
Route::get('/track-order', [PublicOrderController::class, 'trackForm'])->name('orders.track');
Route::post('/track-order', [PublicOrderController::class, 'track'])->middleware('throttle:10,1')->name('orders.track.lookup');
Route::get('/order-received/{trackingCode}', [PublicOrderController::class, 'confirmation'])->name('orders.confirmation');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

// Server-to-server payment notification; it cannot use browser authentication.
Route::post('/mpesa/callback', [MpesaCallbackController::class, 'handleCallback'])
    ->name('mpesa.callback');

// ------------------------
// CUSTOMER ROUTES
// ------------------------
Route::prefix('user')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('user.')
    ->group(function () {

    
        // Dashboard (Updated to fetch and pass customer orders)
Route::get('/dashboard', function () {
    $orders = auth()->user()->orders()->with('product')->latest()->get();
    return view('user.dashboard', compact('orders'));
})->name('dashboard');

        // Orders CRUD
        Route::resource('orders', UserOrderController::class)->only(['index', 'store']);

        // Products (view only)
        Route::get('/products', [UserProductController::class, 'index'])
            ->name('products.index');
            Route::get('/vaccinations', [UserVaccinationController::class, 'index'])
            ->name('vaccinations.index');
});

// ------------------------
// ADMIN ROUTES
// ------------------------
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            $products = \App\Models\Product::all(); // Load products for admin dashboard
            return view('admin.dashboard', compact('products'));
        })->name('dashboard');

        // Products CRUD
        Route::resource('products', AdminProductController::class);

        // Orders CRUD
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update', 'destroy']);

        // Vaccinations CRUD
        Route::resource('vaccinations', AdminVaccinationController::class);

        // Sales page
        Route::get('/sales', [SalesController::class, 'index'])
             ->name('sales.index');

        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
});

// ------------------------
// PROFILE ROUTES
// ------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ------------------------
// AUTH ROUTES
// ------------------------
require __DIR__.'/auth.php';
