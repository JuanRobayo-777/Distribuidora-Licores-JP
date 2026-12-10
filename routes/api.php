<?php

use App\Http\Controllers\Api\LicorController;
use Illuminate\Support\Facades\Route;

Route::apiResource('licores', LicorController::class);
