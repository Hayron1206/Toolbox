<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class QrCodeController extends Controller
{
    private const QUIET_ZONE_MODULES = 4;

    public function __construct(private readonly ArquivoResultadoService $resultados)
    {
    }

    public function index()
    {
        return view('ferramentas.utilitarios.qrcode');
    }

    public function visualizar(Request $request)
    {
        $dados = $request->validate([
            'conteudo' => ['required', 'string', 'max:2000'],
            'largura' => ['required', 'integer', 'min:100', 'max:1200'],
            'altura' => ['required', 'integer', 'min:100', 'max:1200'],
            'fundo' => ['required', 'in:com_fundo,sem_fundo'],
        ]);

        try {
            $matriz = $this->obterMatriz(trim($dados['conteudo']));
            $svg = $this->gerarSvg(
                $matriz,
                (int) $dados['largura'],
                (int) $dados['altura'],
                $dados['fundo'] === 'com_fundo'
            );

            return response($svg)
                ->header('Content-Type', 'image/svg+xml')
                ->header('Cache-Control', 'no-store');
        } catch (Throwable) {
            return response()->json([
                'message' => 'Não foi possível criar a pré-visualização. Confira ou reduza o conteúdo.',
            ], 422);
        }
    }

    public function gerar(Request $request)
    {
        $dados = $request->validate([
            'conteudo' => ['required', 'string', 'max:2000'],
            'largura' => ['required', 'integer', 'min:100', 'max:1200'],
            'altura' => ['required', 'integer', 'min:100', 'max:1200'],
            'formato' => ['required', 'in:png,svg'],
            'fundo' => ['required', 'in:com_fundo,sem_fundo'],
            'nome_arquivo' => ['nullable', 'string', 'max:100'],
        ], [
            'conteudo.required' => 'Informe o texto ou link para gerar o QR Code.',
            'conteudo.max' => 'O conteúdo deve ter no máximo 2.000 caracteres.',
            'largura.min' => 'A largura mínima é 100 px.',
            'largura.max' => 'A largura máxima é 1.200 px.',
            'altura.min' => 'A altura mínima é 100 px.',
            'altura.max' => 'A altura máxima é 1.200 px.',
            'formato.in' => 'Escolha PNG ou SVG como formato de saída.',
            'fundo.in' => 'Escolha se o QR Code terá fundo branco ou transparente.',
        ]);

        $caminhoTemporario = null;

        try {
            $matriz = $this->obterMatriz(trim($dados['conteudo']));
            $comFundo = $dados['fundo'] === 'com_fundo';

            if ($dados['formato'] === 'png') {
                if (! function_exists('imagecreatetruecolor')) {
                    return back()->withInput()->with('error', 'A extensão GD do PHP é necessária para gerar arquivos PNG. Habilite a extensão no Laragon ou escolha SVG.');
                }

                $conteudoArquivo = $this->gerarPng(
                    $matriz,
                    (int) $dados['largura'],
                    (int) $dados['altura'],
                    $comFundo
                );
                $mimeType = 'image/png';
                $extensao = 'png';
            } else {
                $conteudoArquivo = $this->gerarSvg(
                    $matriz,
                    (int) $dados['largura'],
                    (int) $dados['altura'],
                    $comFundo
                );
                $mimeType = 'image/svg+xml';
                $extensao = 'svg';
            }

            if (! is_string($conteudoArquivo) || $conteudoArquivo === '') {
                throw new \RuntimeException('Não foi possível renderizar o QR Code.');
            }

            $nomeBase = pathinfo((string) ($dados['nome_arquivo'] ?? ''), PATHINFO_FILENAME);
            $nomeBase = Str::slug($nomeBase, '_');
            $nomeBase = $nomeBase !== '' ? $nomeBase : 'qrcode_' . now()->format('Ymd_His');
            $nomeArquivo = $nomeBase . '.' . $extensao;
            $caminhoTemporario = storage_path('app/qrcode_' . Str::random(40) . '.' . $extensao);

            if (file_put_contents($caminhoTemporario, $conteudoArquivo, LOCK_EX) === false) {
                throw new \RuntimeException('Não foi possível salvar temporariamente o QR Code.');
            }

            $token = $this->resultados->criar(
                $caminhoTemporario,
                $nomeArquivo,
                $mimeType,
                (int) $request->user()->id,
                'ferramentas.utilitarios.qrcode',
                [
                    'options' => [
                        'width' => (int) $dados['largura'],
                        'height' => (int) $dados['altura'],
                        'format' => $extensao,
                        'background' => $comFundo ? 'branco' : 'transparente',
                        'quiet_zone_modules' => self::QUIET_ZONE_MODULES,
                    ],
                ]
            );

            return redirect()->route('ferramentas.resultado_arquivo', $token);
        } catch (Throwable $exception) {
            report($exception);

            if ($caminhoTemporario && is_file($caminhoTemporario)) {
                @unlink($caminhoTemporario);
            }

            return back()->withInput()->with('error', 'Não foi possível gerar o QR Code. Confira o conteúdo ou tente reduzi-lo.');
        }
    }

    private function obterMatriz(string $conteudo): array
    {
        return (new \TCPDF2DBarcode($conteudo, 'QRCODE,M'))->getBarcodeArray();
    }

    private function gerarSvg(array $matriz, int $largura, int $altura, bool $comFundo): string
    {
        $dimensoes = $this->dimensoesRenderizadas($matriz, $largura, $altura);
        $svg = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d">',
            $dimensoes['canvas_width'],
            $dimensoes['canvas_height'],
            $dimensoes['canvas_width'],
            $dimensoes['canvas_height']
        );

        if ($comFundo) {
            $svg .= sprintf(
                '<rect width="%d" height="%d" fill="#ffffff"/>',
                $dimensoes['canvas_width'],
                $dimensoes['canvas_height']
            );
        }

        $svg .= '<g fill="#000000">';
        foreach ($matriz['bcode'] as $linha => $modulos) {
            foreach ($modulos as $coluna => $preenchido) {
                if ($preenchido !== 1) {
                    continue;
                }

                $x = $dimensoes['offset_x'] + ($coluna * $dimensoes['scale']);
                $y = $dimensoes['offset_y'] + ($linha * $dimensoes['scale']);
                $svg .= sprintf(
                    '<rect x="%d" y="%d" width="%d" height="%d"/>',
                    $x,
                    $y,
                    $dimensoes['scale'],
                    $dimensoes['scale']
                );
            }
        }
        $svg .= '</g></svg>';

        return $svg;
    }

    private function gerarPng(array $matriz, int $largura, int $altura, bool $comFundo): string
    {
        $dimensoes = $this->dimensoesRenderizadas($matriz, $largura, $altura);
        $imagem = imagecreatetruecolor($dimensoes['canvas_width'], $dimensoes['canvas_height']);
        if ($imagem === false) {
            throw new \RuntimeException('Não foi possível criar a imagem do QR Code.');
        }

        imagealphablending($imagem, false);
        imagesavealpha($imagem, true);

        $fundo = $comFundo
            ? imagecolorallocate($imagem, 255, 255, 255)
            : imagecolorallocatealpha($imagem, 255, 255, 255, 127);
        imagefill($imagem, 0, 0, $fundo);
        $preto = imagecolorallocate($imagem, 0, 0, 0);

        foreach ($matriz['bcode'] as $linha => $modulos) {
            foreach ($modulos as $coluna => $preenchido) {
                if ($preenchido !== 1) {
                    continue;
                }

                $x = $dimensoes['offset_x'] + ($coluna * $dimensoes['scale']);
                $y = $dimensoes['offset_y'] + ($linha * $dimensoes['scale']);
                imagefilledrectangle(
                    $imagem,
                    $x,
                    $y,
                    $x + $dimensoes['scale'] - 1,
                    $y + $dimensoes['scale'] - 1,
                    $preto
                );
            }
        }

        ob_start();
        imagepng($imagem);
        $conteudo = ob_get_clean();
        imagedestroy($imagem);

        return is_string($conteudo) ? $conteudo : '';
    }

    private function dimensoesRenderizadas(array $matriz, int $largura, int $altura): array
    {
        $colunas = max(1, (int) $matriz['num_cols']);
        $linhas = max(1, (int) $matriz['num_rows']);
        $modulosComMargem = max($colunas, $linhas) + (self::QUIET_ZONE_MODULES * 2);
        $escala = max(1, intdiv(min($largura, $altura), $modulosComMargem));
        $areaQrLargura = $colunas * $escala;
        $areaQrAltura = $linhas * $escala;
        $margem = self::QUIET_ZONE_MODULES * $escala;
        $canvasWidth = max($largura, $areaQrLargura + ($margem * 2));
        $canvasHeight = max($altura, $areaQrAltura + ($margem * 2));

        return [
            'scale' => $escala,
            'canvas_width' => $canvasWidth,
            'canvas_height' => $canvasHeight,
            'offset_x' => intdiv($canvasWidth - $areaQrLargura, 2),
            'offset_y' => intdiv($canvasHeight - $areaQrAltura, 2),
        ];
    }
}

