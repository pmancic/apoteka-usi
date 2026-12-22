<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('transakcijas', App\Http\Controllers\TransakcijaController::class)->except('edit', 'update', 'destroy');

Route::resource('magacins', App\Http\Controllers\MagacinController::class)->only('index', 'show');

Route::resource('robas', App\Http\Controllers\RobaController::class)->except('edit', 'update', 'destroy');

Route::resource('izvestajs', App\Http\Controllers\IzvestajController::class)->except('edit', 'update', 'destroy');
