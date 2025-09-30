<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\POSController;
use App\Http\Controllers\PaymentController;

Route::get('/', [POSController::class, 'index'])->name('pos.index');
Route::post('/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
