<?php

use App\Http\Controllers\TextoController;
use Illuminate\Support\Facades\Route;

Route::get('/texto/duplicatas', [TextoController::class, 'duplicatas'])->name('texto.duplicatas');
Route::post('/texto/duplicatas', [TextoController::class, 'processarDuplicatas'])->name('texto.duplicatas.post');

Route::get('/texto/limpador', [TextoController::class, 'limpador'])->name('texto.limpador');
Route::post('/texto/limpador', [TextoController::class, 'processarLimpador'])->name('texto.limpador.post');

Route::get('/texto/comparador', [TextoController::class, 'comparador'])->name('texto.comparador');
Route::post('/texto/comparador', [TextoController::class, 'processarComparador'])->name('texto.comparador.post');

Route::get('/texto/separador', [TextoController::class, 'separador'])->name('texto.separador');
Route::post('/texto/separador', [TextoController::class, 'processarSeparador'])->name('texto.separador.post');

// Formatador de Texto (MAIÚSCULAS / minúsculas / Título)
Route::get('/texto/formatador', [TextoController::class, 'formatador'])->name('texto.formatador');
Route::post('/texto/formatador', [TextoController::class, 'processarFormatador'])->name('texto.formatador.post');
