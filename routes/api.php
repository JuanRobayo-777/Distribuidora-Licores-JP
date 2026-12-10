<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LicorController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

// Lectura pública
Route::get('/licores', [LicorController::class, 'index']);
Route::get('/licores/{licor}', [LicorController::class, 'show']);

// Escritura protegida con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/licores', [LicorController::class, 'store']);
    Route::put('/licores/{licor}', [LicorController::class, 'update']);
    Route::patch('/licores/{licor}', [LicorController::class, 'update']);
    Route::delete('/licores/{licor}', [LicorController::class, 'destroy']);
});
