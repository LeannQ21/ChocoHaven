<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');
});

Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');

    Route::resource('sales', SaleController::class)
        ->only(['index', 'create', 'store']);

    Route::resource('staff', StaffController::class)
        ->parameters(['staff' => 'user'])
    ->except('show');

    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

    require __DIR__ . '/products.php';
    require __DIR__ . '/customers.php';

});
