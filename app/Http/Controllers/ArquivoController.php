<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;
use Illuminate\Http\Request;
use ZipArchive;

class ArquivoController extends Controller
{
    public function __construct(private readonly ArquivoResultadoService $resultados)
    {
    }

    public function compactar()
    {
        return view('ferramentas.utilitarios.compactar_zip');
    }

    public function processarCompactacao(Request $request)
    {
        $request->validate([
            'arquivos' => 'required|array|min:1|max:20',
            'arquivos.*' => 'required|file|max:20480',
            'nome' => 'nullable|string|max:60',
        ]);

        if (!class_exists(ZipArchive::class)) {
            return back()->withErrors(['arquivos' => 'A extensão Zip do PHP está desabilitada. Habilite extension=zip no php.ini e reinicie o Laragon.'])->withInput();
        }

        $nome = trim((string) $request->input('nome', '')) ?: 'arquivos';
        $nome = preg_replace('/[^A-Za-z0-9_-]+/', '_', pathinfo($nome, PATHINFO_FILENAME)) ?: 'arquivos';
        $caminhoZip = storage_path('app/compactado_' . uniqid() . '.zip');
        $zip = new ZipArchive();

        if ($zip->open($caminhoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->withErrors(['arquivos' => 'Não foi possível criar o arquivo ZIP.']);
        }

        foreach ($request->file('arquivos') as $indice => $arquivo) {
            $nomeOriginal = basename(str_replace('\\', '/', $arquivo->getClientOriginalName()));
            $nomeNoZip = sprintf('%02d_%s', $indice + 1, $nomeOriginal);
            if (!$zip->addFile($arquivo->getPathname(), $nomeNoZip)) {
                $zip->close();
                @unlink($caminhoZip);
                return back()->withErrors(['arquivos' => 'Não foi possível adicionar um dos arquivos ao ZIP.']);
            }
        }

        if (!$zip->close()) {
            @unlink($caminhoZip);
            return back()->withErrors(['arquivos' => 'Não foi possível finalizar o arquivo ZIP.']);
        }

        $token = $this->resultados->criar(
            $caminhoZip,
            'compactado_' . $nome . '.zip',
            'application/zip',
            (int) auth()->id(),
            'ferramentas.utilitarios.compactar_zip',
            [
                'input_files' => array_map(fn ($arquivo) => $arquivo->getClientOriginalName(), $request->file('arquivos')),
                'options' => [],
            ]
        );

        return redirect()->route('ferramentas.resultado_arquivo', $token);
    }
}
