<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
