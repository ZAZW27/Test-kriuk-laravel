<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index'); 

Route::middleware(['auth'])->group(function (){
    Route::resource('menus', MenuController::class); 
});

require __DIR__.'/auth.php';
