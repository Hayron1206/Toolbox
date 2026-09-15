<?php

use Illuminate\Support\Facades\Route;

Route::view('/utilitarios/qrcode', 'ferramentas.utilitarios.qrcode')->name('utilitarios.qrcode');
Route::view('/utilitarios/hash', 'ferramentas.utilitarios.hash')->name('utilitarios.hash');
Route::get('/utilitarios/renomeador', function () {
    return 'Página Renomeador';
})->name('utilitarios.renomeador');
Route::get('/utilitarios/organizador', function () {
    return 'Página Organizador';
})->name('utilitarios.organizador');
