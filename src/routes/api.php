<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// ── PUBLIC ──────────────────────────────────────────────────
Route::post('/auth/login',  [ApiController::class, 'login']);
Route::get('/bikes',        [ApiController::class, 'getBikes']);
Route::get('/bikes/{id}',   [ApiController::class, 'getBikeDetail']);

// ── PROTECTED (perlu token Sanctum) ─────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout',    [ApiController::class, 'logout']);
    Route::get('/me',              [ApiController::class, 'me']);
    Route::get('/rentals',         [ApiController::class, 'getRentals']);
    Route::get('/rentals/active',  [ApiController::class, 'getActiveRentals']);

    // Super Admin only
    Route::get('/users',           [ApiController::class, 'getUsers']);
});
