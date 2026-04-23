<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Salon Management Routes
    Route::resource('services', ServiceController::class);
    Route::resource('appointments', AppointmentController::class);
    Route::put('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.updateStatus');
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/history', [PaymentController::class, 'history'])->name('payments.history');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('appointments/{appointment}/payment', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('appointments/{appointment}/payment', [PaymentController::class, 'store'])->name('payments.store');
});

require __DIR__.'/auth.php';