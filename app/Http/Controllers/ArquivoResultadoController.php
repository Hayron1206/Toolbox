<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;
use Illuminate\Support\Facades\Route;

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
        $toolKey = $resultado['tool_key'] ?? $this->buscarToolKeyNoHistorico($token);
        $toolKey = match ($toolKey) {
            // Chave histórica anterior à rota oficial da tela de compressão PDF.
            'ferramentas.pdf.comprimir' => 'ferramentas.pdf.comprimirpdf',
            default => $toolKey,
        };

        $configuracao = $this->configuracaoDaFerramenta($toolKey, $extensao)
            ?? $this->configuracaoLegada($extensao, $nomeArquivo);

        return view('ferramentas.resultado_arquivo', [
            'nomeArquivo' => $resultado['nome_arquivo'],
            'downloadUrl' => route('ferramentas.resultado_arquivo.download', $token),
            'titulo' => $configuracao['titulo'],
            'icone' => $configuracao['icone'],
            'tema' => $configuracao['tema'],
            'retornoUrl' => route($configuracao['retorno']),
            'previewUrl' => $toolKey === 'ferramentas.utilitarios.qrcode'
                ? route('ferramentas.resultado_arquivo.preview', $token)
                : null,
        ]);
    }

    public function preview(string $token)
    {
        $resultado = $this->resultados->obter($token, (int) auth()->id());

        if (($resultado['tool_key'] ?? null) !== 'ferramentas.utilitarios.qrcode') {
            abort(404);
        }

        return response()->file($resultado['caminho'], [
            'Content-Type' => $resultado['mime_type'],
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
    public function baixar(string $token)
    {
        $resultado = $this->resultados->obter($token, (int) auth()->id());

        return response()->download($resultado['caminho'], $resultado['nome_arquivo'], [
            'Content-Type' => $resultado['mime_type'],
        ]);
    }

    private function buscarToolKeyNoHistorico(string $token): ?string
    {
        $entrada = collect($this->resultados->historico((int) auth()->id()))
            ->first(fn (array $item) => ($item['result_token'] ?? null) === $token);

        return $entrada['tool_key'] ?? null;
    }

    private function configuracaoDaFerramenta(?string $toolKey, string $extensao): ?array
    {
        if (! is_string($toolKey) || ! Route::has($toolKey)) {
            return null;
        }

        return match ($toolKey) {
            'ferramentas.imagem.redimensionar' => [
                'titulo' => 'Imagem redimensionada',
                'icone' => 'fas fa-expand-arrows-alt',
                'tema' => 'info',
                'retorno' => $toolKey,
            ],
            'ferramentas.imagem.conversor_imagem' => [
                'titulo' => 'Imagem convertida',
                'icone' => 'fas fa-exchange-alt',
                'tema' => 'warning',
                'retorno' => $toolKey,
            ],            'ferramentas.imagem.comprimir' => [
                'titulo' => $extensao === 'zip' ? 'Imagens comprimidas' : 'Imagem comprimida',
                'icone' => 'fas fa-compress-arrows-alt',
                'tema' => 'primary',
                'retorno' => $toolKey,
            ],
            'ferramentas.imagem.pdf_para_imagens' => [
                'titulo' => $extensao === 'zip' ? 'Imagens extraídas' : 'Imagem extraída',
                'icone' => $extensao === 'zip' ? 'fas fa-file-archive' : 'fas fa-file-image',
                'tema' => 'primary',
                'retorno' => $toolKey,
            ],
            'ferramentas.pdf.juntar' => [
                'titulo' => 'PDF unido',
                'icone' => 'fas fa-file-pdf',
                'tema' => 'success',
                'retorno' => $toolKey,
            ],
            'ferramentas.pdf.imagens_para_pdf' => [
                'titulo' => 'PDF pronto',
                'icone' => 'fas fa-file-pdf',
                'tema' => 'success',
                'retorno' => $toolKey,
            ],
            'ferramentas.pdf.comprimirpdf' => [
                'titulo' => 'PDF comprimido',
                'icone' => 'fas fa-file-pdf',
                'tema' => 'success',
                'retorno' => $toolKey,
            ],
            'ferramentas.utilitarios.qrcode' => [
                'titulo' => 'QR Code gerado',
                'icone' => 'fas fa-qrcode',
                'tema' => 'primary',
                'retorno' => $toolKey,
            ],
            'ferramentas.utilitarios.compactar_zip' => [
                'titulo' => 'Arquivo compactado',
                'icone' => 'fas fa-file-archive',
                'tema' => 'primary',
                'retorno' => $toolKey,
            ],
            'ferramentas.utilitarios.renomeador' => [
                'titulo' => 'Arquivos renomeados',
                'icone' => 'fas fa-edit',
                'tema' => 'primary',
                'retorno' => $toolKey,
            ],
            'ferramentas.utilitarios.organizador' => [
                'titulo' => 'Arquivos organizados',
                'icone' => 'fas fa-folder-open',
                'tema' => 'success',
                'retorno' => $toolKey,
            ],
            default => null,
        };
    }

    private function configuracaoLegada(string $extensao, string $nomeArquivo): array
    {
        return match (true) {
            $extensao === 'pdf' && str_starts_with($nomeArquivo, 'pdf_unido_') => ['titulo' => 'PDF pronto', 'icone' => 'fas fa-file-pdf', 'tema' => 'success', 'retorno' => 'ferramentas.pdf.juntar'],
            $extensao === 'pdf' && str_ends_with($nomeArquivo, '_comprimido.pdf') => ['titulo' => 'PDF comprimido', 'icone' => 'fas fa-file-pdf', 'tema' => 'success', 'retorno' => 'ferramentas.pdf.comprimirpdf'],
            $extensao === 'pdf' => ['titulo' => 'PDF pronto', 'icone' => 'fas fa-file-pdf', 'tema' => 'success', 'retorno' => 'ferramentas.pdf.imagens_para_pdf'],
            $extensao === 'zip' && str_starts_with($nomeArquivo, 'compactado_') => ['titulo' => 'ZIP pronto', 'icone' => 'fas fa-file-archive', 'tema' => 'primary', 'retorno' => 'ferramentas.utilitarios.compactar_zip'],
            $extensao === 'zip' && str_starts_with($nomeArquivo, 'imagens_comprimidas') => ['titulo' => 'Imagens comprimidas', 'icone' => 'fas fa-file-archive', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.comprimir'],
            'zip' => ['titulo' => 'Arquivo pronto', 'icone' => 'fas fa-file-archive', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.pdf_para_imagens'],
            str_contains($nomeArquivo, '_comprimida.') => ['titulo' => 'Imagem comprimida', 'icone' => 'fas fa-compress-arrows-alt', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.comprimir'],
            str_contains($nomeArquivo, '_redimensionada.') => ['titulo' => 'Imagem redimensionada', 'icone' => 'fas fa-expand-arrows-alt', 'tema' => 'info', 'retorno' => 'ferramentas.imagem.redimensionar'],
            default => ['titulo' => 'Imagem pronta', 'icone' => 'fas fa-file-image', 'tema' => 'primary', 'retorno' => 'ferramentas.imagem.redimensionar'],
        };
    }
}






