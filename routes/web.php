<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| SECRET ADMIN (NO AUTH)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    Route::get('/dashboard', function () {

        if (request('key') !== '9fA2xK_8QpLm_2026') {
            abort(404);
        }

        return view('admin.dashboard');
    });

    Route::get('/skills', function () {
        if (request('key') !== '9fA2xK_8QpLm_2026') {
            abort(404);
        }
        return app(\App\Http\Controllers\Admin\SkillController::class)->index();
    });

    Route::get('/projects', function () {
        if (request('key') !== '9fA2xK_8QpLm_2026') {
            abort(404);
        }
        return app(\App\Http\Controllers\Admin\ProjectController::class)->index();
    });

    Route::get('/messages', function () {
        if (request('key') !== '9fA2xK_8QpLm_2026') {
            abort(404);
        }
        return app(\App\Http\Controllers\Admin\MessageController::class)->index();
    });

});
