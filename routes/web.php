<?php

use App\Http\Controllers\TasaCambioController;
use Illuminate\Support\Facades\Route;

Route::get('/tasa-cambio', [TasaCambioController::class, 'index']);
