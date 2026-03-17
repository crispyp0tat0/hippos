<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', 'dashboard')->middleware('auth');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__ . '/settings.php';
