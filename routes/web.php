<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::get('/admin', [AdminController::class, 'index'])->name('admin');

require __DIR__.'/settings.php';
