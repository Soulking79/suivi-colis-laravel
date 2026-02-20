<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ColisController;
use App\Http\Controllers\SuiviController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('colis', ColisController::class);

Route::get('/suivi', [SuiviController::class, 'index'])->name('suivi.form');
Route::post('/suivi/rechercher', [SuiviController::class, 'rechercher'])->name('suivi.rechercher');