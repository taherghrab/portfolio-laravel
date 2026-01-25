<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------
| Public Pages
|--------------------
*/

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');



/*
|--------------------
| Authentication
|--------------------
*/



/*
|--------------------
| Admin Dashboard
|--------------------
*/

use App\Http\Controllers\ContactController;

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');
