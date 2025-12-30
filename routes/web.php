<?php

use App\Actions\Profile\DeleteUserAction;
use App\Actions\Profile\EditProfileAction;
use App\Actions\Profile\UpdateProfileAction;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', EditProfileAction::class)->name('profile.edit');
    Route::patch('/profile', UpdateProfileAction::class)->name('profile.update');
    Route::delete('/profile', DeleteUserAction::class)->name('profile.destroy');
});

require __DIR__.'/auth.php';
