<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;

class ArquivoResultadoController extends Controller
{
    public function __construct(private readonly ArquivoResultadoService $resultados)
    {
    }

    public function exibir(string $token)
    {
        $resultado = $this->resultados->obter($token, (int) auth()->id());
        $extensao = strtolower(pathinfo($resultado['nome_arquivo'], PATHINFO_EXTENSION));
        $nomeArquivo = strtolower($resultado['nome_arquivo']);
        $configuracao = match (true) {
            $extensao === 'pdf' && str_starts_with($nomeArquivo, 'pdf_unido_') => ['titulo' => 'PDF pronto', 'icone' => 'fas fa-file-pdf', 'tema' => 'success', 'retorno' => 'ferramentas.pdf.juntar'],
            $extensao === 'pdf' => ['titulo' => 'PDF pronto', 'icone' => 'fas fa-file-pdf', 'tema' => 'success', 'retorno' => 'ferramentas.pdf.imagens_para_pdf'],
            $extensao === 'zip' && str_starts_with($nomeArquivo, 'compactado_') => ['titulo' => 'ZIP pronto', 'icone' => 'fas fa-file-archive', 'tema' => 'primary', 'retorno' => 'ferramentas.utilitarios.compactar_zip'],
            $extensao === 'zip' && str_starts_with($nomeArquivo, 'imagens_comprimidas') => ['titulo' => 'Imagens comprimidas', 'icone' => 'fas fa-file-archive', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.comprimir'],
            'zip' => ['titulo' => 'Arquivo pronto', 'icone' => 'fas fa-file-archive', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.pdf_para_imagens'],
            str_contains($nomeArquivo, '_comprimida.') => ['titulo' => 'Imagem comprimida', 'icone' => 'fas fa-compress-arrows-alt', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.comprimir'],
            default => ['titulo' => 'Imagem pronta', 'icone' => 'fas fa-file-image', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.redimensionar'],
        };

        return view('ferramentas.resultado_arquivo', [
            'nomeArquivo' => $resultado['nome_arquivo'],
            'downloadUrl' => route('ferramentas.resultado_arquivo.download', $token),
            'titulo' => $configuracao['titulo'],
            'icone' => $configuracao['icone'],
            'tema' => $configuracao['tema'],
            'retornoUrl' => route($configuracao['retorno']),
        ]);
    }

    public function baixar(string $token)
    {
        $resultado = $this->resultados->obter($token, (int) auth()->id());

        return response()->download($resultado['caminho'], $resultado['nome_arquivo'], [
            'Content-Type' => $resultado['mime_type'],
        ]);
    }
}
