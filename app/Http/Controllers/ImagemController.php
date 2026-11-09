<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use ZipArchive;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process; // <-- IMPORTANTE: Adicionámos isto para executar o Python!

class ImagemController extends Controller
{
    public function __construct(private readonly ArquivoResultadoService $resultados)
    {
    }

    // ==========================================
    // 1. REDIMENSIONAR
    // ==========================================
    public function redimensionar()
    {
        return view('ferramentas.imagem.redimensionar');
    }

    public function processarRedimensionar(Request $request)
    {
        $request->validate([
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Máx 5MB
            'largura' => 'required|integer|min:10',
            'altura' => 'required|integer|min:10',
        ]);

        $manager = new ImageManager(new Driver());
        $imagem = $manager->read($request->file('imagem'));
        $imagem->resize($request->largura, $request->altura);

        $nomeOriginal = pathinfo($request->file('imagem')->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao = $request->file('imagem')->getClientOriginalExtension();
        $novoNome = $nomeOriginal . '_redimensionada.' . $extensao;

        $caminhoTemp = storage_path('app/temp_' . $novoNome);
        $imagem->save($caminhoTemp);

        return $this->responderResultado($request, $this->resultados->criar(
            $caminhoTemp,
            $novoNome,
            mime_content_type($caminhoTemp) ?: 'application/octet-stream',
            (int) auth()->id(),
            'ferramentas.imagem.redimensionar',
            [
                'input_files' => [$request->file('imagem')->getClientOriginalName()],
                'options' => ['width' => (int) $request->largura, 'height' => (int) $request->altura],
            ]
        ));
    }

    // ==========================================
    // 2. COMPRIMIR
    // ==========================================
    public function comprimir()
    {
        return view('ferramentas.imagem.comprimir');
    }

    public function processarComprimir(Request $request)
    {
        if ($request->boolean('lote')) {
            return $this->processarComprimirLote($request);
        }

        $request->validate([
            'imagem' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240', // Máx 10MB
            'qualidade' => 'required|integer|min:1|max:100',
        ]);

        $manager = new ImageManager(new Driver());
        $imagem = $manager->read($request->file('imagem'));

        $nomeOriginal = pathinfo($request->file('imagem')->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao = $request->file('imagem')->getClientOriginalExtension();
        $novoNome = $nomeOriginal . '_comprimida.' . $extensao;

        $caminhoTemp = storage_path('app/temp_' . time() . '_' . $novoNome);
        $this->salvarImagemComQualidade(
            $imagem,
            $extensao,
            (int) $request->qualidade,
            $request->file('imagem')->getPathname(),
            $caminhoTemp
        );

        return $this->responderResultado($request, $this->resultados->criar(
            $caminhoTemp,
            $novoNome,
            mime_content_type($caminhoTemp) ?: 'application/octet-stream',
            (int) auth()->id(),
            'ferramentas.imagem.comprimir',
            [
                'input_files' => [$request->file('imagem')->getClientOriginalName()],
                'options' => ['quality' => (int) $request->qualidade, 'batch' => false],
            ]
        ));
    }

    public function processarComprimirLote(Request $request)
    {
        $request->validate([
            'imagens' => 'required|array|min:2|max:20',
            'imagens.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'qualidade' => 'required|integer|min:1|max:100',
        ]);

        if (!class_exists(ZipArchive::class)) {
            return back()->withErrors([
                'imagens' => 'A extensão Zip do PHP está desabilitada. Habilite extension=zip no php.ini e reinicie o Laragon.',
            ]);
        }

        $diretorioTemp = storage_path('app/temp_lote_imagens_' . uniqid());
        File::makeDirectory($diretorioTemp, 0755, true);
        $caminhoZip = storage_path('app/lote_imagens_' . uniqid() . '.zip');
        $zip = new ZipArchive();

        try {
            if ($zip->open($caminhoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Não foi possível criar o arquivo ZIP.');
            }

            $manager = new ImageManager(new Driver());
            foreach ($request->file('imagens') as $indice => $arquivo) {
                $nomeBase = pathinfo($arquivo->getClientOriginalName(), PATHINFO_FILENAME);
                $extensao = strtolower($arquivo->getClientOriginalExtension());
                $nomeSeguro = preg_replace('/[^A-Za-z0-9_-]+/', '_', $nomeBase) ?: 'imagem';
                $nomeNoZip = sprintf('%02d_%s_comprimida.%s', $indice + 1, $nomeSeguro, $extensao);
                $caminhoImagem = $diretorioTemp . DIRECTORY_SEPARATOR . $nomeNoZip;

                $this->salvarImagemComQualidade(
                    $manager->read($arquivo->getPathname()),
                    $extensao,
                    (int) $request->input('qualidade'),
                    $arquivo->getPathname(),
                    $caminhoImagem
                );
                if (!$zip->addFile($caminhoImagem, $nomeNoZip)) {
                    throw new \RuntimeException("Não foi possível adicionar {$nomeNoZip} ao ZIP.");
                }
            }

            if (!$zip->close()) {
                throw new \RuntimeException('Não foi possível finalizar o arquivo ZIP.');
            }

            File::deleteDirectory($diretorioTemp);
            return $this->responderResultado($request, $this->resultados->criar(
                $caminhoZip,
                'imagens_comprimidas.zip',
                'application/zip',
                (int) auth()->id(),
                'ferramentas.imagem.comprimir',
                [
                    'input_files' => array_map(fn ($arquivo) => $arquivo->getClientOriginalName(), $request->file('imagens')),
                    'options' => ['quality' => (int) $request->input('qualidade'), 'batch' => true],
                ]
            ));
        } catch (\Throwable $e) {
            $zip->close();
            File::deleteDirectory($diretorioTemp);
            if (File::exists($caminhoZip)) {
                File::delete($caminhoZip);
            }

            report($e);
            return back()->withErrors(['imagens' => 'Não foi possível processar as imagens. Confira os arquivos e tente novamente.']);
        }
    }

    // ==========================================
    // 3. PDF PARA IMAGENS
    // ==========================================
    public function pdfParaImagens()
    {
        return view('ferramentas.imagem.pdf_para_imagens');
    }

    public function processarPdfParaImagens(Request $request)
    {
        if (!class_exists(ZipArchive::class)) {
            return response()->json([
                'message' => 'A extensão Zip do PHP está desabilitada. Habilite extension=zip no php.ini e reinicie o Laragon.',
            ], 500);
        }

        // 1. Agora validamos um ARRAY de PDFs
        $request->validate([
            'pdfs' => 'required|array',
            'pdfs.*' => 'required|mimes:pdf|max:20480', // Máx 20MB por cada ficheiro
            'formato' => 'required|in:jpg,png,webp',
        ]);

        $pdfs = $request->file('pdfs'); // Recebemos vários!
        $formato = $request->formato;

        // Cria uma pasta "Mãe" temporária para este lote
        $pastaTempBase = storage_path('app/temp_lote_pdf2img_' . time());
        File::makeDirectory($pastaTempBase);
        
        $scriptPython = base_path('scripts/conversor_pdf.py');
        $python = env('PYTHON_BINARY');
        if (!$python) {
            $python = PHP_OS_FAMILY === 'Windows'
                ? base_path('.venv/Scripts/python.exe')
                : base_path('.venv/bin/python');
        }
        if (!is_file($python)) {
            $python = 'python';
        }
        
        try {
            $todasImagens = [];

            // 2. O Loop Mágico: Passa cada PDF no Python
            foreach ($pdfs as $pdfFile) {
                $nomeOriginal = pathinfo($pdfFile->getClientOriginalName(), PATHINFO_FILENAME);
                $caminhoPdf = $pdfFile->getPathname();
                
                // Cria uma subpasta para as imagens deste PDF específico não se misturarem
                $pastaTempPdf = $pastaTempBase . '/' . md5($nomeOriginal . time());
                File::makeDirectory($pastaTempPdf);

                // Manda o Python trabalhar neste PDF
                $resultado = Process::run([
                    $python,
                    $scriptPython,
                    $caminhoPdf,
                    $pastaTempPdf,
                    $formato
                ]);

                if (!$resultado->successful() || str_contains($resultado->output(), 'ERRO')) {
                    $detalhes = trim($resultado->errorOutput() ?: $resultado->output());
                    throw new \Exception("Erro no Python ao processar o ficheiro '{$nomeOriginal}'. {$detalhes}");
                }

                // Vai ler as imagens que o Python cuspiu nesta subpasta
                $arquivos = File::files($pastaTempPdf);
                
                foreach ($arquivos as $indice => $arquivo) {
                    $numeroReal = $indice + 1;
                    // Exemplo de nome: "Fatura_pag_1.jpg", "Fatura_pag_2.jpg"
                    // Se for um lote (vários PDFs), cria uma subpasta com o nome do PDF dentro do ZIP!
                if (count($pdfs) > 1) {
                    $nomeFinalZip = $nomeOriginal . '/pag_' . $numeroReal . '.' . $formato;
                } else {
                    $nomeFinalZip = $nomeOriginal . '_pag_' . $numeroReal . '.' . $formato;
                }

                $todasImagens[] = [
                    'caminho_real' => $arquivo->getPathname(),
                    'nome_zip' => $nomeFinalZip
                ];
                }
            }

            $totalGerado = count($todasImagens);

            if ($totalGerado === 0) {
                throw new \Exception("Nenhuma imagem foi gerada. Verifique se os PDFs estão vazios.");
            }

            // ========================================================
            // CENÁRIO 1: Apenas 1 imagem gerada no lote inteiro
            // ========================================================
            if ($totalGerado === 1) {
                $imagem = $todasImagens[0];
                $caminhoFinal = storage_path('app/temp_' . time() . '_' . $imagem['nome_zip']);
                File::move($imagem['caminho_real'], $caminhoFinal);
                File::deleteDirectory($pastaTempBase); // Limpeza
                
                return $this->responderResultado($request, $this->resultados->criar(
                    $caminhoFinal,
                    $imagem['nome_zip'],
                    mime_content_type($caminhoFinal) ?: 'application/octet-stream',
                    (int) auth()->id(),
                    'ferramentas.imagem.pdf_para_imagens',
                    [
                        'input_files' => [$pdfs[0]->getClientOriginalName()],
                        'options' => ['format' => $formato, 'batch' => count($pdfs) > 1],
                    ]
                ));
            } 
            
            // ========================================================
            // CENÁRIO 2: Múltiplas imagens (Cria o ZIP final)
            // ========================================================
            else {
                // Se mandou vários PDFs, o Zip chama-se "Lote_PDFs", se mandou só 1, leva o nome do PDF original
                $nomeDoZip = count($pdfs) > 1 ? 'Lote_PDFs_Imagens.zip' : pathinfo($pdfs[0]->getClientOriginalName(), PATHINFO_FILENAME) . '_imagens.zip';
                $caminhoZip = storage_path('app/' . $nomeDoZip);

                $zip = new ZipArchive();
                $zip->open($caminhoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);

                foreach ($todasImagens as $img) {
                    $zip->addFile($img['caminho_real'], $img['nome_zip']);
                }

                $zip->close();
                File::deleteDirectory($pastaTempBase); // Limpeza de lixo

                return $this->responderResultado($request, $this->resultados->criar(
                    $caminhoZip,
                    $nomeDoZip,
                    'application/zip',
                    (int) auth()->id(),
                    'ferramentas.imagem.pdf_para_imagens',
                    [
                        'input_files' => array_map(fn ($pdf) => $pdf->getClientOriginalName(), $pdfs),
                        'options' => ['format' => $formato, 'batch' => true],
                    ]
                ));
            }

        } catch (\Exception $e) {
            // Limpeza de emergência
            if (isset($pastaTempBase) && File::exists($pastaTempBase)) File::deleteDirectory($pastaTempBase);
            if (isset($caminhoZip) && File::exists($caminhoZip)) File::delete($caminhoZip);

            // Devolve um Erro 500 para o JavaScript (Fetch) apanhar bonitinho
            return response()->json(['message' => 'Erro ao processar: ' . $e->getMessage()], 500);
        }
    }

    private function responderResultado(Request $request, string $token)
    {
        $url = route('ferramentas.resultado_arquivo', $token);

        return $request->expectsJson()
            ? response()->json(['redirect' => $url])
            : redirect()->to($url);
    }

    // ==========================================
    // 4. Conversor de Imagem (PNG, JPG, WEBP)
    // ==========================================

    public function conversorImagem()
    {
        return view('ferramentas.imagem.conversor_imagem');
    }

    public function processarConversorImagem(Request $request)
    {
        $request->validate([
            'imagens' => 'required|array|min:1|max:20',
            'imagens.*' => 'required|file|mimes:jpeg,jpg,png,gif,webp,bmp,avif|max:10240',
            'formato_destino' => 'required|in:jpeg,png,webp,gif,bmp,avif',
            'qualidade' => 'required|in:alta,equilibrada,compacta',
            'nome_arquivo' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\pN _.-]+$/u'],
        ]);

        if (!class_exists(ZipArchive::class) && count($request->file('imagens')) > 1) {
            return back()->withInput()->withErrors([
                'imagens' => 'A extensão Zip do PHP precisa estar habilitada para baixar várias imagens juntas.',
            ]);
        }

        $arquivos = $request->file('imagens');
        $extensaoDestino = $request->input('formato_destino');
        $qualidade = ['alta' => 92, 'equilibrada' => 76, 'compacta' => 55][$request->input('qualidade')];
        $extensaoArquivo = $extensaoDestino === 'jpeg' ? 'jpg' : $extensaoDestino;
        $diretorioTemp = storage_path('app/temp_conversor_' . uniqid('', true));
        File::makeDirectory($diretorioTemp, 0755, true);
        $caminhoZip = $diretorioTemp . DIRECTORY_SEPARATOR . 'imagens_convertidas.zip';
        $zip = null;

        try {
            if (count($arquivos) > 1) {
                $zip = new ZipArchive();
                if ($zip->open($caminhoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                    throw new \RuntimeException('Não foi possível criar o arquivo ZIP.');
                }
            }

            $manager = new ImageManager(new Driver());
            foreach ($arquivos as $indice => $arquivo) {
                $nomeBase = pathinfo($arquivo->getClientOriginalName(), PATHINFO_FILENAME);
                $nomeSeguro = preg_replace('/[^A-Za-z0-9_-]+/', '_', $nomeBase) ?: 'imagem';
                $nomeSaida = count($arquivos) > 1
                    ? sprintf('%02d_%s_convertida.%s', $indice + 1, $nomeSeguro, $extensaoArquivo)
                    : $nomeSeguro . '_convertida.' . $extensaoArquivo;
                $caminhoSaida = $diretorioTemp . DIRECTORY_SEPARATOR . $nomeSaida;
                $imagem = $manager->read($arquivo->getPathname());

                if (in_array($extensaoDestino, ['jpeg', 'webp', 'avif'], true)) {
                    $imagem->save($caminhoSaida, quality: $qualidade);
                } else {
                    if ($extensaoDestino === 'png') {
                        $cores = ['alta' => 256, 'equilibrada' => 192, 'compacta' => 128][$request->input('qualidade')];
                        $imagem->reduceColors($cores);
                    }
                    $imagem->save($caminhoSaida);
                }

                if ($zip !== null) {
                    if (!$zip->addFile($caminhoSaida, $nomeSaida)) {
                        throw new \RuntimeException("Não foi possível adicionar {$nomeSaida} ao ZIP.");
                    }
                    $zip->setCompressionName($nomeSaida, ZipArchive::CM_DEFLATE);
                }
            }

            if ($zip !== null && !$zip->close()) {
                throw new \RuntimeException('Não foi possível finalizar o arquivo ZIP.');
            }

            $resultadoZip = count($arquivos) > 1;
            $caminhoResultado = $resultadoZip ? $caminhoZip : $diretorioTemp . DIRECTORY_SEPARATOR . pathinfo($arquivos[0]->getClientOriginalName(), PATHINFO_FILENAME) . '_convertida.' . $extensaoArquivo;
            if (!$resultadoZip) {
                $nomeBase = pathinfo($arquivos[0]->getClientOriginalName(), PATHINFO_FILENAME);
                $nomeSeguro = preg_replace('/[^A-Za-z0-9_-]+/', '_', $nomeBase) ?: 'imagem';
                $caminhoResultado = $diretorioTemp . DIRECTORY_SEPARATOR . $nomeSeguro . '_convertida.' . $extensaoArquivo;
            }

            $nomeSolicitado = trim((string) $request->input('nome_arquivo', ''));
            $nomeSolicitado = $nomeSolicitado !== ''
                ? (preg_replace('/[^\pL\pN_-]+/u', '_', pathinfo($nomeSolicitado, PATHINFO_FILENAME)) ?: '')
                : '';
            $nomeResultado = $resultadoZip
                ? (($nomeSolicitado !== '' ? $nomeSolicitado : 'imagens_convertidas') . '.zip')
                : (($nomeSolicitado !== '' ? $nomeSolicitado : pathinfo($caminhoResultado, PATHINFO_FILENAME)) . '.' . $extensaoArquivo);
            $mimeResultado = $resultadoZip ? 'application/zip' : (mime_content_type($caminhoResultado) ?: 'application/octet-stream');
            $token = $this->resultados->criar(
                $caminhoResultado,
                $nomeResultado,
                $mimeResultado,
                (int) auth()->id(),
                'ferramentas.imagem.conversor_imagem',
                [
                    'input_files' => array_map(fn ($arquivo) => $arquivo->getClientOriginalName(), $arquivos),
                    'options' => ['format' => $extensaoDestino, 'quality' => $request->input('qualidade'), 'batch' => $resultadoZip],
                ]
            );

            File::deleteDirectory($diretorioTemp);
            return $this->responderResultado($request, $token);
        } catch (\Throwable $e) {
            if ($zip instanceof ZipArchive) {
                @$zip->close();
            }
            File::deleteDirectory($diretorioTemp);
            report($e);
            return back()->withInput()->withErrors([
                'imagens' => 'Não foi possível converter os arquivos. Confira os formatos e tente novamente.',
            ]);
        }
    }

    private function salvarImagemComQualidade($imagem, string $extensao, int $qualidade, string $origem, string $destino): void
    {
        if (strtolower($extensao) === 'png') {
            $limiteBytes = filesize($origem) * ($qualidade / 100);
            $cores = $qualidade < 100
                ? (int) round(8 + (($qualidade - 1) * (248 / 99)))
                : null;
            $primeiraTentativa = true;

            do {
                if (!$primeiraTentativa) {
                    $imagem = (new ImageManager(new Driver()))->read($origem);
                }

                if ($cores !== null) {
                    $imagem->reduceColors($cores);
                }

                $imagem->save($destino);
                if (filesize($destino) <= $limiteBytes) {
                    return;
                }

                if ($cores === null || $cores <= 2) {
                    break;
                }

                $primeiraTentativa = false;
                $cores = max(2, (int) floor($cores * 0.75));
            } while (true);
        } else {
            $imagem->save($destino, quality: $qualidade);
        }

        if (filesize($destino) >= filesize($origem)) {
            if (!copy($origem, $destino)) {
                throw new \RuntimeException('Não foi possível preservar a imagem original após a conversão.');
            }
        }
    }
}
