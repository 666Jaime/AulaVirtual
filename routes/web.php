<?php

use App\Http\Controllers\EntregaController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio.index');
})->name('inicio');

Route::get('/entregas', [EntregaController::class, 'index'])->name('entregas.index');
Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
Route::get('/ranking', [RankingController::class, 'mostrarRanking'])->name('ranking');
