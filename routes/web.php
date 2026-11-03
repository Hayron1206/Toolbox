<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToolHistoryController;
use App\Http\Controllers\UserFavoriteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::redirect('/home', '/');
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/historico', [ToolHistoryController::class, 'index'])->name('historico.index');
    Route::delete('/historico', [ToolHistoryController::class, 'destroyAll'])->name('historico.destroy_all');
    Route::delete('/historico/{token}', [ToolHistoryController::class, 'destroy'])->name('historico.destroy');
    Route::get('/favoritos', [UserFavoriteController::class, 'index'])->name('favoritos.index');
    Route::post('/favoritos/{toolKey}', [UserFavoriteController::class, 'store'])->name('favoritos.store');
    Route::delete('/favoritos/{toolKey}', [UserFavoriteController::class, 'destroy'])->name('favoritos.destroy');

    Route::prefix('ferramentas')->name('ferramentas.')->group(function () {
        require __DIR__.'/texto.php';
        require __DIR__.'/planilhas.php';
        require __DIR__.'/pdf.php';
        require __DIR__.'/imagem.php';
        require __DIR__.'/utilitarios.php';
        require __DIR__.'/resultados.php';
    });
});
