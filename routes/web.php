<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index']);

// Rotas provisórias para o menu
Route::prefix('ferramentas')->name('ferramentas.')->group(function () {
    
    // Texto e Listas
    Route::get('/texto/comparador', function() { return 'Página Comparador'; })->name('texto.comparador');
    Route::get('/texto/limpador', function() { return 'Página Limpador'; })->name('texto.limpador');
    Route::get('/texto/duplicatas', function() { return 'Página Duplicatas'; })->name('texto.duplicatas');
    Route::get('/texto/separador', function() { return 'Página Separador'; })->name('texto.separador');

    // Planilhas
    Route::get('/planilhas/unir', function() { return 'Página Unir Planilhas'; })->name('planilhas.unir');
    Route::get('/planilhas/divisor', function() { return 'Página Divisor'; })->name('planilhas.divisor');

    // Utilitários
    Route::get('/utilitarios/qrcode', function() { return 'Página QR Code'; })->name('utilitarios.qrcode');
    Route::get('/utilitarios/hash', function() { return 'Página Hash'; })->name('utilitarios.hash');
});
