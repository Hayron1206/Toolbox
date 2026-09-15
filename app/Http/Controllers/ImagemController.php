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
            (int) auth()->id()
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
        $imagem->save($caminhoTemp, quality: $request->qualidade);

        return $this->responderResultado($request, $this->resultados->criar(
            $caminhoTemp,
            $novoNome,
            mime_content_type($caminhoTemp) ?: 'application/octet-stream',
            (int) auth()->id()
        ));
    }

    // ==========================================
    // 3. PDF PARA IMAGENS (AGORA USANDO PYTHON!)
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
                    (int) auth()->id()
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
                    (int) auth()->id()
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
}