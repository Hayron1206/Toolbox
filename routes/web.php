<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::redirect('/home', '/');
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');

    Route::prefix('ferramentas')->name('ferramentas.')->group(function () {
        require __DIR__.'/texto.php';
        require __DIR__.'/planilhas.php';
        require __DIR__.'/pdf.php';
        require __DIR__.'/imagem.php';
        require __DIR__.'/utilitarios.php';
        require __DIR__.'/resultados.php';
    });
});
