<?php

use Illuminate\Support\Facades\Route;


// PUBLIC/GUEST V1 ROUTES (Login, Register, etc.)
Route::prefix('v1')->group(function () {
    // We only require the auth routes here
    // Except the refresh route and the logout route which are handled by the middleware
    require base_path('routes/api/v1/auth.php');
});

// Group of routes that require authentication
Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('v1')->group(base_path('routes/api/v1/api.php'));
});