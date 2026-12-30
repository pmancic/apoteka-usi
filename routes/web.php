<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IzvestajController;
use App\Http\Controllers\MagacinController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RobaController;
use App\Http\Controllers\TransakcijaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:magistar_farmacije')->group(function () {
        Route::get('magacins/create', [MagacinController::class, 'create'])->name('magacins.create');
        Route::post('magacins', [MagacinController::class, 'store'])->name('magacins.store');
        Route::get('magacins/{magacin}/edit', [MagacinController::class, 'edit'])->name('magacins.edit');
        Route::put('magacins/{magacin}', [MagacinController::class, 'update'])->name('magacins.update');
        Route::delete('magacins/{magacin}', [MagacinController::class, 'destroy'])->name('magacins.destroy');

        Route::get('robas/create', [RobaController::class, 'create'])->name('robas.create');
        Route::post('robas', [RobaController::class, 'store'])->name('robas.store');
        Route::get('robas/{roba}/edit', [RobaController::class, 'edit'])->name('robas.edit');
        Route::put('robas/{roba}', [RobaController::class, 'update'])->name('robas.update');
        Route::delete('robas/{roba}', [RobaController::class, 'destroy'])->name('robas.destroy');

        Route::resource('izvestajs', IzvestajController::class);

        Route::post('transakcijas/{transakcija}/odobri', [TransakcijaController::class, 'odobri'])
            ->name('transakcijas.odobri');
        Route::post('transakcijas/{transakcija}/odbij', [TransakcijaController::class, 'odbij'])
            ->name('transakcijas.odbij');
    });

    Route::resource('magacins', MagacinController::class)->only(['index', 'show']);
    Route::resource('robas', RobaController::class)->only(['index', 'show']);

    Route::middleware('role:magacioner')->group(function () {
        Route::post('transakcijas/{transakcija}/prijem', [TransakcijaController::class, 'primiPorudzbinu'])
            ->name('transakcijas.prijem');
    });

    Route::resource('transakcijas', TransakcijaController::class);
});

require __DIR__.'/auth.php';
