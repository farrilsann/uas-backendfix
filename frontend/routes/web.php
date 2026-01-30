<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\Admin\ConcertAdminController;
/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('layouts.dashboard');
    })->name('dashboard');

    Route::get('/concerts', [ConcertController::class, 'index'])
        ->name('concerts.index');

    Route::get('/concerts/{id}/order', [ConcertController::class, 'order'])
        ->name('concerts.order');

    Route::post('/concerts/{id}/order', [ConcertController::class, 'storeOrder'])
        ->name('concerts.order.store');

    Route::get('/concerts/{id}', [ConcertController::class, 'show'])
    ->name('concerts.show');

    Route::get('/concerts/{id}/payment', [ConcertController::class, 'payment'])
        ->name('concerts.payment');

    Route::post('/concerts/{id}/add-to-cart', [ConcertController::class, 'addToCart'])
        ->name('concerts.addToCart');

    Route::post('/checkout', [ConcertController::class, 'checkout'])
        ->name('cart.checkout');

    Route::get('/cart', [ConcertController::class, 'cart'])
        ->name('cart.index');

    Route::post('/checkout', [ConcertController::class, 'checkout'])
    ->name('cart.checkout');

    Route::get('/payment', function () {
    return view('payment.index');
})->name('payment.index');

Route::post('/payment', function () {
    // simulasi pembayaran sukses
    session()->forget('cart');
    return view('payment.success');
})->name('payment.process');

Route::get('/admin/concerts/create', [ConcertAdminController::class, 'create'])
        ->name('admin.concerts.create');

    Route::post('/admin/concerts', [ConcertAdminController::class, 'store'])
        ->name('admin.concerts.store');



});
