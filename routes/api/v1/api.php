<?php

use App\Http\Controllers\V1\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/**
 * V1 routes
 * They are all under the /v1 prefix and also protected
 */

// protected auth routes
Route::post('/refresh', [LoginController::class, 'refresh']);

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// --------------------------------------------------------------------------
Route::get('/user', function (Request $request) {
    return $request->user();
});

