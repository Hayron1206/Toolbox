<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TextoController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ImagemController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index']);

// Rotas provisórias para o menu
Route::prefix('ferramentas')->name('ferramentas.')->group(function () {
    
    // Texto e Listas
    Route::get('/texto/limpador', [TextoController::class, 'limpador'])->name('texto.limpador');
    Route::post('/texto/limpador', [TextoController::class, 'processarLimpador'])->name('texto.limpador.post');

    Route::get('/texto/comparador', [TextoController::class, 'comparador'])->name('texto.comparador');
    Route::get('/texto/duplicatas', [TextoController::class, 'duplicatas'])->name('texto.duplicatas');
    Route::get('/texto/separador', [TextoController::class, 'separador'])->name('texto.separador');

    // Planilhas
    Route::get('/planilhas/unir', function() { return 'Página Unir Planilhas'; })->name('planilhas.unir');
    Route::get('/planilhas/divisor', function() { return 'Página Divisor'; })->name('planilhas.divisor');

    // --- PDF ---
    Route::get('/pdf/juntar', [PdfController::class, 'juntar'])->name('pdf.juntar');
    Route::post('/pdf/juntar', [PdfController::class, 'processarJuntar'])->name('pdf.juntar.post');

    // --- IMAGEM ---
    Route::get('/imagem/redimensionar', [ImagemController::class, 'redimensionar'])->name('imagem.redimensionar');
    Route::post('/imagem/redimensionar', [ImagemController::class, 'processarRedimensionar'])->name('imagem.redimensionar.post');

    // Utilitários
    Route::get('/utilitarios/qrcode', function() { return 'Página QR Code'; })->name('utilitarios.qrcode');
    Route::get('/utilitarios/hash', function() { return 'Página Hash'; })->name('utilitarios.hash');
    Route::get('/utilitarios/renomeador', function() { return 'Página Renomeador'; })->name('utilitarios.renomeador');
    Route::get('/utilitarios/organizador', function() { return 'Página Organizador'; })->name('utilitarios.organizador');

});
