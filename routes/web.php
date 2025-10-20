<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use \App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/checkout/{product}', [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/midtrans/token/{product}', [PaymentController::class, 'getSnapToken'])->name('midtrans.token');
Route::post('/payment/notification', [PaymentController::class, 'handleNotification']);

require __DIR__.'/auth.php';
