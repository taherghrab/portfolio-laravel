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

Auth::routes([
    'register' => false
]);

/*
|--------------------
| Admin Dashboard
|--------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

});
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('skills', App\Http\Controllers\Admin\SkillController::class);
    Route::resource('projects', App\Http\Controllers\Admin\ProjectController::class);
    Route::get('messages', [App\Http\Controllers\Admin\MessageController::class, 'index'])
        ->name('messages.index');
    Route::delete('messages/{message}', [App\Http\Controllers\Admin\MessageController::class, 'destroy'])
    ->name('messages.destroy');
});
use App\Http\Controllers\ContactController;

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');
