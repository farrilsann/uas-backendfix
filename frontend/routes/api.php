<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ConcertController;
use App\Http\Controllers\Api\OrderController;

Route::get('/concerts', [ConcertController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
