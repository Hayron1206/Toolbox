<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use iio\libmergepdf\Merger;
use TCPDF;

class PdfController extends Controller
{
    // Mostra a tela (View)
    public function juntar()
    {
        return view('ferramentas.pdf.juntar');
    }

    // Processa o Upload e Junta os PDFs
    public function processarJuntar(Request $request){
        // Validação: Garante que os ficheiros foram enviados e são obrigatoriamente PDFs
        $request->validate([
            'pdfs' => 'required|array',
            'pdfs.*' => 'mimes:pdf|max:10240', // Max 10MB por ficheiro (pode ajustar)
        ], [
            'pdfs.required' => 'Tem de selecionar pelo menos um ficheiro PDF.',
            'pdfs.*.mimes' => 'Apenas ficheiros com a extensão .pdf são permitidos.'
        ]);

        try {
            $merger = new Merger();

            // Percorre os ficheiros submetidos temporariamente e adiciona-os ao Merger
            foreach ($request->file('pdfs') as $pdf) {
                $merger->addFile($pdf->getPathname());
            }

            // Gera o ficheiro final em memória
            $pdfFinal = $merger->merge();
            $nomeFicheiro = 'pdf_unido_' . date('Ymd_His') . '.pdf';

            // Retorna como Download para o utilizador
            return response()->streamDownload(function () use ($pdfFinal) {
                echo $pdfFinal;
            }, $nomeFicheiro, ['Content-Type' => 'application/pdf']);

        } catch (\Exception $e) {
            return back()->with('error', 'Ocorreu um erro ao juntar os PDFs: ' . $e->getMessage());
        }
    }

    public function imagensParaPdf(){
        return view('ferramentas.pdf.imagens_para_pdf');
    }

    // Processa o envio e gera o PDF
    public function processarImagensParaPdf(Request $request){
        // Adicionamos a validação para o nome do arquivo
        $request->validate([
            'nome_arquivo' => 'nullable|string|max:100',
            'margem' => 'required|in:pequena,grande,nenhuma',
            'imagens' => 'required|array',
            'imagens.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $margens = [
            'pequena' => 12,
            'grande' => 25,
            'nenhuma' => 0,
        ];

        $margemSelecionada = $margens[$request->input('margem', 'pequena')];

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('Toolbox');
        $pdf->SetAuthor(auth()->user()->name ?? 'Usuário');
        $pdf->SetTitle('Imagens para PDF');
        
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetAutoPageBreak(TRUE, 0);

        foreach ($request->file('imagens') as $imagem) {
            $pdf->AddPage();

            $caminhoImagem = $imagem->getPathname();
            $dimensoes = getimagesize($caminhoImagem);

            $larguraOriginal = $dimensoes[0] ?? 0;
            $alturaOriginal = $dimensoes[1] ?? 0;

            $larguraDisponivel = $pdf->getPageWidth() - ($margemSelecionada * 2);
            $alturaDisponivel = $pdf->getPageHeight() - ($margemSelecionada * 2);

            $x = $margemSelecionada;
            $y = $margemSelecionada;
            $largura = $larguraOriginal;
            $altura = $alturaOriginal;

            if ($larguraOriginal > 0 && $alturaOriginal > 0) {
                $ratio = $larguraOriginal / $alturaOriginal;

                if ($larguraOriginal >= $alturaOriginal) {
                    $largura = $larguraDisponivel;
                    $altura = $largura / $ratio;

                    if ($altura > $alturaDisponivel) {
                        $altura = $alturaDisponivel;
                        $largura = $altura * $ratio;
                    }

                    $x = $margemSelecionada + (($larguraDisponivel - $largura) / 2);
                    $y = $margemSelecionada + (($alturaDisponivel - $altura) / 2);
                } else {
                    $maxLargura = $larguraDisponivel * 0.85;
                    $maxAltura = $alturaDisponivel * 0.85;
                    $escala = min($maxLargura / $larguraOriginal, $maxAltura / $alturaOriginal);

                    $largura = $larguraOriginal * $escala;
                    $altura = $alturaOriginal * $escala;

                    $x = $margemSelecionada + (($larguraDisponivel - $largura) / 2);
                    $y = $margemSelecionada + (($alturaDisponivel - $altura) / 2);
                }
            }

            $pdf->Image($caminhoImagem, $x, $y, $largura, $altura, '', '', '', false, 300, '', false, false, 0, 'CT', false, false);
        }

        // Pega o nome digitado ou usa 'img_para_pdf' se estiver vazio
        $nomeInput = $request->input('nome_arquivo');
        if (empty($nomeInput)) {
            $nomeInput = 'img_para_pdf';
        }
        
        // Limpa o nome (converte espaços em traços, remove acentos) para evitar erros no download
        $nomeLimpo = \Illuminate\Support\Str::slug($nomeInput);
        $nomeArquivo = $nomeLimpo . '.pdf';
        
        $caminhoTemp = storage_path('app/' . $nomeArquivo);

        $pdf->Output($caminhoTemp, 'F');

        return response()->download($caminhoTemp)->deleteFileAfterSend(true);
    }

}