<?php

use Illuminate\Support\Facades\Route;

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
| Contact (Public)
|--------------------
*/
use App\Http\Controllers\ContactController;

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

/*
|--------------------
| 🔐 SECRET ADMIN DASHBOARD (NO AUTH)
|--------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/{secret}', function ($secret) {

        if ($secret !== env('ADMIN_SECRET')) {
            abort(404);
        }

        return view('admin.dashboard');
    });

    Route::get('/{secret}/skills', function ($secret) {
        if ($secret !== env('ADMIN_SECRET')) abort(404);
        return app(App\Http\Controllers\Admin\SkillController::class)->index();
    });

    Route::get('/{secret}/projects', function ($secret) {
        if ($secret !== env('ADMIN_SECRET')) abort(404);
        return app(App\Http\Controllers\Admin\ProjectController::class)->index();
    });

    Route::get('/{secret}/messages', function ($secret) {
        if ($secret !== env('ADMIN_SECRET')) abort(404);
        return app(App\Http\Controllers\Admin\MessageController::class)->index();
    });

});
