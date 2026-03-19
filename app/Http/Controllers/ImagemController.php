<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImagemController extends Controller
{
    // 1. Mostra a tela
    public function redimensionar()
    {
        return view('ferramentas.imagem.redimensionar');
    }

    // 2. Recebe e processa a imagem
    public function processarRedimensionar(Request $request)
    {
        // Validação: garante que enviaram uma imagem e os tamanhos
        $request->validate([
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Máx 5MB
            'largura' => 'required|integer|min:10',
            'altura' => 'required|integer|min:10',
        ]);

        // Inicia o "motor" de imagens
        $manager = new ImageManager(new Driver());
        
        // Lê a imagem que o utilizador enviou
        $imagem = $manager->read($request->file('imagem'));

        // Redimensiona para a largura e altura pedidas
        $imagem->resize($request->largura, $request->altura);

        // Gera um nome único para o ficheiro final
        $nomeOriginal = pathinfo($request->file('imagem')->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao = $request->file('imagem')->getClientOriginalExtension();
        $novoNome = $nomeOriginal . '_redimensionada.' . $extensao;

        // Guarda temporariamente e envia para download
        $caminhoTemp = storage_path('app/temp_' . $novoNome);
        $imagem->save($caminhoTemp);

        return response()->download($caminhoTemp)->deleteFileAfterSend(true);
    }
}