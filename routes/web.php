<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

/*
|--------------------
| Public
|--------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------
| 🔐 SECRET ADMIN (NO LOGIN)
|--------------------
*/
Route::middleware('admin.secret')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::resource('skills', App\Http\Controllers\Admin\SkillController::class);
    Route::resource('projects', App\Http\Controllers\Admin\ProjectController::class);

    Route::get('messages', [App\Http\Controllers\Admin\MessageController::class, 'index']);
    Route::delete('messages/{message}', [App\Http\Controllers\Admin\MessageController::class, 'destroy']);

});
