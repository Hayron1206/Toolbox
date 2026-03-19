<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use iio\libmergepdf\Merger;

class PdfController extends Controller
{
    // Mostra a tela (View)
    public function juntar()
    {
        return view('ferramentas.pdf.juntar');
    }

    // Processa o Upload e Junta os PDFs
    public function processarJuntar(Request $request)
    {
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
}