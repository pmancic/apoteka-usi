<?php

use App\Http\Controllers\Api\RobaApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('roba', RobaApiController::class)->parameters([
    'roba' => 'roba',
]);
