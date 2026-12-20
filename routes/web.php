<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/posts');

// Breeze sends users to "dashboard" after login and registration.
Route::redirect('/dashboard', '/posts')->name('dashboard');

// no-store stops the Back button from showing these pages after logout.
Route::middleware(['auth', 'cache.headers:no_store,private'])->group(function () {
    Route::resource('posts', PostController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
