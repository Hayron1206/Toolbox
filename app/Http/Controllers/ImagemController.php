<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use ZipArchive;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process; // <-- IMPORTANTE: Adicionámos isto para executar o Python!

class ImagemController extends Controller
{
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

        return response()->download($caminhoTemp)->deleteFileAfterSend(true);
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

        return response()->download($caminhoTemp)->deleteFileAfterSend(true);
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
        $request->validate([
            'pdf' => 'required|mimes:pdf|max:20480', // Máx 20MB
            'formato' => 'required|in:jpg,png,webp',
        ]);

        $pdfFile = $request->file('pdf');
        $formato = $request->formato;
        $nomeOriginal = pathinfo($pdfFile->getClientOriginalName(), PATHINFO_FILENAME);

        // Cria a pasta temporária onde o Python vai deitar as imagens
        $pastaTemp = storage_path('app/temp_pdf2img_' . time());
        File::makeDirectory($pastaTemp);

        $caminhoPdf = $pdfFile->getPathname();
        
        // Caminho para o nosso mini-script Python
        $scriptPython = base_path('scripts/conversor_pdf.py');

        try {
            // ========================================================
            // A MAGIA ACONTECE AQUI: O Laravel chama o Python!
            // ========================================================
            $resultado = Process::run([
                'python', // NOTA: Se no seu Windows o comando for python3, altere aqui
                $scriptPython,
                $caminhoPdf,
                $pastaTemp,
                $formato
            ]);

            // Se o Python "gritar" ou der erro
            if (!$resultado->successful() || str_contains($resultado->output(), 'ERRO')) {
                throw new \Exception("Erro no script Python: " . $resultado->errorOutput() . " " . $resultado->output());
            }

            // O Laravel vai à pasta ver quantas imagens o Python gerou
            $arquivos = File::files($pastaTemp);
            $numeroPaginas = count($arquivos);

            if ($numeroPaginas === 0) {
                throw new \Exception("O Python não gerou nenhuma imagem.");
            }

            // ========================================================
            // CENÁRIO 1: APENAS 1 PÁGINA (Descarrega a imagem direto)
            // ========================================================
            if ($numeroPaginas === 1) {
                $caminhoImagemUnica = $arquivos[0]->getPathname();
                $nomeImagemFinal = $nomeOriginal . '.' . $formato;
                
                // Vamos mover a imagem para fora da pasta temp para podermos apagar a pasta
                $caminhoFinal = storage_path('app/temp_' . time() . '_' . $nomeImagemFinal);
                File::move($caminhoImagemUnica, $caminhoFinal);
                
                File::deleteDirectory($pastaTemp); // Limpa o lixo
                
                return response()->download($caminhoFinal, $nomeImagemFinal)->deleteFileAfterSend(true);
            } 
            
            // ========================================================
            // CENÁRIO 2: VÁRIAS PÁGINAS (Cria o ZIP)
            // ========================================================
            else {
                $caminhoZip = storage_path('app/' . $nomeOriginal . '_imagens.zip');

                $zip = new ZipArchive();
                $zip->open($caminhoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);

                // Adiciona todas as imagens que o Python gerou ao ZIP
                foreach ($arquivos as $indice => $arquivo) {
                    $numeroReal = $indice + 1;
                    $nomeImagem = $nomeOriginal . '_pag_' . $numeroReal . '.' . $formato;
                    $zip->addFile($arquivo->getPathname(), $nomeImagem);
                }

                $zip->close();
                File::deleteDirectory($pastaTemp); // Limpa o lixo

                return response()->download($caminhoZip)->deleteFileAfterSend(true);
            }

        } catch (\Exception $e) {
            // Limpeza de emergência caso algo corra mal
            if (isset($pastaTemp) && File::exists($pastaTemp)) File::deleteDirectory($pastaTemp);
            if (isset($caminhoZip) && File::exists($caminhoZip)) File::delete($caminhoZip);

            return back()->withErrors(['Erro ao processar ficheiro: ' . $e->getMessage()]);
        }
    }
}