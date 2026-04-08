<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/rooms', function () {
        return view('roomsview');
    })->name('rooms');

    Route::get('/booking', function () {
        return view('bookingview');
    })->name('booking');

    Route::get('/booking-list', function () {
        return view('bookinglistview');
    })->name('booking.list');

    Route::get('/guest', function () {
        return view('guestview');
    })->name('guest');

    Route::get('/payment', function () {
        return view('paymentview');
    })->name('payment');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';