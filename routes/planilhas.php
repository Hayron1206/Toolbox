<?php

use Illuminate\Support\Facades\Route;

Route::get('/planilhas/unir', function () {
    return 'Página Unir Planilhas';
})->name('planilhas.unir');

Route::get('/planilhas/divisor', function () {
    return 'Página Divisor';
})->name('planilhas.divisor');
