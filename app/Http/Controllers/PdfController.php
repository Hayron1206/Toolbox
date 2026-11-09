<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;
use App\Services\PdfCompressionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use iio\libmergepdf\Merger;
use TCPDF;

class PdfController extends Controller
{
    public function __construct(
        private readonly ArquivoResultadoService $resultados,
        private readonly PdfCompressionService $compressor
    )
    {
    }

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
            'nome_arquivo' => 'nullable|string|max:100',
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
            $nomeBase = pathinfo(trim((string) $request->input('nome_arquivo', '')), PATHINFO_FILENAME);
            $nomeBase = Str::slug($nomeBase, '_');
            $nomeFicheiro = ($nomeBase !== '' ? $nomeBase : 'pdf_unido_' . date('Ymd_His')) . '.pdf';

            $caminhoTemp = storage_path('app/temp_' . Str::random(24) . '.pdf');
            file_put_contents($caminhoTemp, $pdfFinal);

            return $this->responderResultado($request, $this->resultados->criar(
                $caminhoTemp,
                $nomeFicheiro,
                'application/pdf',
                (int) auth()->id(),
                'ferramentas.pdf.juntar',
                [
                    'input_files' => array_map(fn ($pdf) => $pdf->getClientOriginalName(), $request->file('pdfs')),
                    'options' => [],
                ]
            ));

        } catch (\Throwable $e) {
            report($e);

            $mensagemErro = str_contains(mb_strtolower($e->getMessage()), 'encrypted and cannot be processed with fpdi')
                ? 'Um ou mais PDFs estão protegidos por senha. Remova a senha ou a proteção dos arquivos e envie-os novamente para juntar.'
                : 'Não foi possível juntar os PDFs. Confira se os arquivos são válidos e tente novamente.';

            return back()->with('error', $mensagemErro);
        }
    }

    public function comprimirPdf()
    {
        return view('ferramentas.pdf.comprimirpdf');
    }

    public function processarComprimirPdf(Request $request)
    {
        $request->validate([
            'pdf' => 'required|file|mimes:pdf|max:10240',
            'qualidade' => 'required|in:alta,media,baixa',
        ]);

        $qualidade = $request->input('qualidade', 'media');
        $pdf = $request->file('pdf');
        $nomeArquivo = pathinfo($pdf->getClientOriginalName(), PATHINFO_FILENAME) . '_comprimido.pdf';

        try {
            $caminhoTemp = $this->compressor->comprimir($pdf, $qualidade);

            return $this->responderResultado($request, $this->resultados->criar(
                $caminhoTemp,
                $nomeArquivo,
                'application/pdf',
                (int) auth()->id(),
                'ferramentas.pdf.comprimirpdf',
                [
                    'input_files' => [$pdf->getClientOriginalName()],
                    'options' => [
                        'quality' => $qualidade,
                    ],
                ]
            ));
        } catch (\RuntimeException $exception) {
            report($exception);

            return back()->withInput()->with('error', $exception->getMessage());
        }
    }

    public function imagensParaPdf(){
        return view('ferramentas.pdf.imagens_para_pdf');
    }

    // Processa o envio e gera o PDF
    public function processarImagensParaPdf(Request $request){
        $request->validate([
            'nome_arquivo' => 'nullable|string|max:100',
            'margem' => 'required|in:pequena,grande,nenhuma',
            'orientacao' => 'required|in:P,L',
            'tamanho_pagina' => 'required|in:A3,A4,A5,LETTER,LEGAL,personalizada',
            'largura_pagina' => 'nullable|integer|min:100|max:2000',
            'altura_pagina' => 'nullable|integer|min:100|max:2000',
            'qualidade' => 'required|in:alta,media,baixa',
            'imagens' => 'required|array',
            'imagens.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $margens = [
            'pequena' => 12,
            'grande' => 25,
            'nenhuma' => 0,
        ];

        $margemSelecionada = $margens[$request->input('margem', 'pequena')];
        $orientacao = $request->input('orientacao', 'P');
        $tamanhoPagina = $request->input('tamanho_pagina', 'A4');
        $qualidade = $request->input('qualidade', 'media');

        $qualidadeMap = [
            'baixa' => 55,
            'media' => 75,
            'alta' => 95,
        ];

        $formatoPagina = match ($tamanhoPagina) {
            'A3' => 'A3',
            'A5' => 'A5',
            'LETTER' => 'LETTER',
            'LEGAL' => 'LEGAL',
            default => 'A4',
        };

        if ($tamanhoPagina === 'personalizada') {
            $largura = (int) ($request->input('largura_pagina', 210));
            $altura = (int) ($request->input('altura_pagina', 297));
            $formatoPagina = [$largura, $altura];
        }

        $pdf = new TCPDF($orientacao, PDF_UNIT, $formatoPagina, true, 'UTF-8', false);
        $pdf->setJPEGQuality($qualidadeMap[$qualidade] ?? 75);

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

        $nomeInput = $request->input('nome_arquivo');
        if (empty($nomeInput)) {
            $nomeInput = 'img_para_pdf';
        }

        $nomeLimpo = \Illuminate\Support\Str::slug($nomeInput);
        $nomeArquivo = $nomeLimpo . '.pdf';

        $caminhoTemp = storage_path('app/temp_' . Str::random(24) . '.pdf');
        $pdf->Output($caminhoTemp, 'F');

        return $this->responderResultado($request, $this->resultados->criar(
            $caminhoTemp,
            $nomeArquivo,
            'application/pdf',
            (int) auth()->id(),
            'ferramentas.pdf.imagens_para_pdf',
            [
                'input_files' => array_map(fn ($imagem) => $imagem->getClientOriginalName(), $request->file('imagens')),
                'options' => [
                    'quality' => $qualidade,
                    'orientation' => $orientacao,
                    'page_size' => $tamanhoPagina,
                ],
            ]
        ));
    }

    private function responderResultado(Request $request, string $token)
    {
        $url = route('ferramentas.resultado_arquivo', $token);

        return $request->expectsJson()
            ? response()->json(['redirect' => $url])
            : redirect()->to($url);
    }

}


