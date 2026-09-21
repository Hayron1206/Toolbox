<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TextoController extends Controller{
    
    // Exibe as views
    public function comparador() { return view('ferramentas.texto.comparador'); }
    public function limpador() { return view('ferramentas.texto.limpador'); }
    public function duplicatas() { return view('ferramentas.texto.duplicatas'); }
    public function separador() { return view('ferramentas.texto.separador'); }

    // Exibe o formatador de texto
    public function formatador() { return view('ferramentas.texto.formatador'); }

    // Métodos para processar os dados (Backend)
    public function processarLimpador(Request $request){
        $textoSujo = $request->input('texto_input');
        $soNumeros = $request->has('apenas_numeros'); // Checkbox

        if (!$textoSujo) {
            return back()->with('error', 'Por favor, insira algum texto para limpar.');
        }

        // Lógica replicada do seu Python:
        if ($soNumeros) {
            // regex r"[^0-9\n]" do Python
            $textoLimpo = preg_replace('/[^0-9\n]/', '', $textoSujo);
        } else {
            // regex r"[^a-zA-Z0-9 \nÀ-ÿ]" do Python
            $textoLimpo = preg_replace('/[^a-zA-Z0-9 \nÀ-ÿ]/u', '', $textoSujo);
        }

        // Retorna a view com o texto já limpo
        return view('ferramentas.texto.limpador', [
            'textoLimpo' => trim($textoLimpo),
            'textoOriginal' => $textoSujo
        ]);
    }

    // Processa a Divisão de Listas em Grupos
    public function processarSeparador(Request $request){
        $request->validate([
            'texto_input' => 'required|string',
            'tamanho_grupo' => 'required|integer|min:1',
        ]);

        $texto = $request->input('texto_input');
        $tamanho = $request->input('tamanho_grupo');

        // Extrai as linhas removendo espaços extras e ignorando as linhas vazias
        $linhas = explode("\n", str_replace("\r", "", $texto));
        $itens = [];
        foreach ($linhas as $linha) {
            $limpo = trim($linha);
            if ($limpo !== '') {
                $itens[] = $limpo;
            }
        }

        if (count($itens) === 0) {
            return back()->with('error', 'A lista fornecida está vazia ou contém apenas espaços em branco.');
        }

        // Divide a lista em blocos (chunks) com o tamanho especificado (replicando a lógica Python)
        $grupos = array_chunk($itens, $tamanho);
        $resultadoFinal = '';

        // Cria a formatação "--- Grupo X ---"
        foreach ($grupos as $index => $grupo) {
            $numGrupo = $index + 1;
            $resultadoFinal .= "--- Grupo {$numGrupo} ---\n";
            $resultadoFinal .= implode("\n", $grupo);
            $resultadoFinal .= "\n\n";
        }

        return view('ferramentas.texto.separador', [
            'textoOriginal' => $texto,
            'textoLimpo' => trim($resultadoFinal),
            'tamanho_grupo' => $tamanho
        ]);
    }

    // Processa a Comparação de Listas
    public function processarComparador(Request $request){
        $request->validate([
            'lista1' => 'required|string',
            'lista2' => 'required|string',
        ]);

        $lista1 = explode("\n", trim($request->input('lista1')));
        $lista2 = explode("\n", trim($request->input('lista2')));

        // Remove espaços em branco e linhas vazias
        $lista1 = array_filter(array_map('trim', $lista1));
        $lista2 = array_filter(array_map('trim', $lista2));

        // Encontra os itens em comum
        $itensEmComum = array_intersect($lista1, $lista2);

        // Encontra os itens que estão em uma lista mas não na outra
        $itensUnicosLista1 = array_diff($lista1, $lista2);
        $itensUnicosLista2 = array_diff($lista2, $lista1);

        return view('ferramentas.texto.comparador', [
            'itensEmComum' => $itensEmComum,
            'itensUnicosLista1' => $itensUnicosLista1,
            'itensUnicosLista2' => $itensUnicosLista2
        ]);
    }

    // Processa a remoção de duplicatas
    public function processarDuplicatas(Request $request){
        $texto = $request->input('texto_input', '');
        $ignorarCaixa = $request->has('ignorar_caixa');
        $removerEmBranco = $request->has('remover_em_branco');

        if (trim($texto) === '') {
            return back()->with('error', 'Por favor, insira algum texto.');
        }

        $linhas = explode("\n", str_replace("\r", "", $texto));
        $itens = array_map('trim', $linhas);

        $vistos = [];
        $resultado = [];
        $totalRemovidas = 0;

        foreach ($itens as $item) {
            $chave = $ignorarCaixa ? mb_strtolower($item, 'UTF-8') : $item;

            if ($removerEmBranco && $item === '') {
                $totalRemovidas++;
                continue;
            }

            if ($chave === '' && !$removerEmBranco) {
                // permitir linhas em branco, tratadas normalmente for duplicates
            }

            if (array_key_exists($chave, $vistos)) {
                $totalRemovidas++;
                continue;
            }

            $vistos[$chave] = true;
            $resultado[] = $item;
        }

        $textoLimpo = implode("\n", $resultado);

        return view('ferramentas.texto.duplicatas', [
            'textoOriginal' => $texto,
            'textoLimpo' => $textoLimpo,
            'totalRemovidas' => $totalRemovidas
        ]);
    }

    // Processa o formatador de texto (maiúsculas / minúsculas / título)
    public function processarFormatador(Request $request){
        $request->validate([
            'texto_input' => 'required|string',
            'acao' => 'required|string|in:maiuscula,minuscula,titulo'
        ]);

        $texto = $request->input('texto_input');
        $acao = $request->input('acao');

        switch ($acao) {
            case 'maiuscula':
                $resultado = mb_strtoupper($texto, 'UTF-8');
                break;
            case 'minuscula':
                $resultado = mb_strtolower($texto, 'UTF-8');
                break;
            case 'titulo':
                // mb_convert_case with MB_CASE_TITLE não funciona bem com todas as línguas; aplicar uma aproximação
                $resultado = mb_convert_case(mb_strtolower($texto, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
                break;
            default:
                $resultado = $texto;
        }

        return view('ferramentas.texto.formatador', [
            'textoOriginal' => $texto,
            'textoFormatado' => $resultado,
            'acao' => $acao
        ]);
    }
}