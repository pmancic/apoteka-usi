<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IzvestajController;
use App\Http\Controllers\MagacinController;
use App\Http\Controllers\RobaController;
use App\Http\Controllers\TransakcijaController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('magacins', MagacinController::class)->only(['index', 'show']);

    Route::middleware('role:magistar_farmacije')->group(function () {
        Route::get('robas/create', [RobaController::class, 'create'])->name('robas.create');
        Route::post('robas', [RobaController::class, 'store'])->name('robas.store');
        Route::resource('izvestajs', IzvestajController::class)->except(['edit', 'update', 'destroy']);
    });
    Route::resource('robas', RobaController::class)->only(['index', 'show']);

    Route::middleware('role:magacioner,magistar_farmacije')->group(function () {
        Route::post('transakcijas/{transakcija}/potvrdi', [TransakcijaController::class, 'potvrdiZahtev'])
            ->name('transakcijas.potvrdi');
        Route::post('transakcijas/{transakcija}/prijem', [TransakcijaController::class, 'primiPorudzbinu'])
            ->name('transakcijas.prijem');
    });

    Route::resource('transakcijas', TransakcijaController::class)->except(['edit', 'update', 'destroy']);
});
