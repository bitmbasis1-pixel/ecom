<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;

Route::get('/', [WelcomeController::class, 'index'])->name('home');
Route::get('/about', [WelcomeController::class, 'about'])->name('about');
Route::post('/make-full-name', [WelcomeController::class, 'makeFullName'])->name('make.full.name');
Route::get('/contact', [WelcomeController::class, 'contact'])->name('contact');