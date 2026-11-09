<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;
use Illuminate\Http\Request;

class TextoController extends Controller{

    public function __construct(private readonly ArquivoResultadoService $historico)
    {
    }
    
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

        $this->registrarOperacao(
            'ferramentas.texto.limpador',
            ['Texto de entrada (' . mb_strlen($textoSujo, 'UTF-8') . ' caracteres)'],
            ['apenas_numeros' => $soNumeros],
            'Texto limpo',
            trim($textoLimpo)
        );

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

        $this->registrarOperacao(
            'ferramentas.texto.separador',
            ['Lista (' . count($itens) . ' itens)'],
            ['tamanho_grupo' => $tamanho],
            'Lista separada',
            trim($resultadoFinal)
        );

        return view('ferramentas.texto.separador', [
            'textoOriginal' => $texto,
            'textoLimpo' => trim($resultadoFinal),
            'tamanho_grupo' => $tamanho
        ]);
    }

    // Processa a Comparação de Listas
    public function processarComparador(Request $request){
        $request->validate([
            'lista_a' => 'required|string',
            'lista_b' => 'required|string',
        ]);

        $listaA = explode("\n", trim($request->input('lista_a')));
        $listaB = explode("\n", trim($request->input('lista_b')));

        $listaA = array_values(array_filter(array_map('trim', $listaA), fn ($item) => $item !== ''));
        $listaB = array_values(array_filter(array_map('trim', $listaB), fn ($item) => $item !== ''));
        $ignorarCaixa = $request->boolean('ignorar_caixa');
        $normalizar = fn (string $item) => $ignorarCaixa ? mb_strtolower($item, 'UTF-8') : $item;
        $chavesB = array_map($normalizar, $listaB);

        $apenasA = array_values(array_filter($listaA, fn ($item) => !in_array($normalizar($item), $chavesB, true)));
        $apenasB = array_values(array_filter($listaB, fn ($item) => !in_array($normalizar($item), array_map($normalizar, $listaA), true)));
        $emAmbas = array_values(array_filter($listaA, fn ($item) => in_array($normalizar($item), $chavesB, true)));
        $resultado = implode("\n", [...$apenasA, ...$apenasB, ...$emAmbas]);

        $this->registrarOperacao(
            'ferramentas.texto.comparador',
            ['Lista A (' . count($listaA) . ' itens)', 'Lista B (' . count($listaB) . ' itens)'],
            ['ignorar_caixa' => $ignorarCaixa],
            'Comparação de listas',
            $resultado
        );

        return view('ferramentas.texto.comparador', [
            'lista_a' => $request->input('lista_a'),
            'lista_b' => $request->input('lista_b'),
            'apenasA' => implode("\n", $apenasA),
            'apenasB' => implode("\n", $apenasB),
            'emAmbas' => implode("\n", $emAmbas),
            'contagem' => ['a' => count($apenasA), 'b' => count($apenasB), 'ambas' => count($emAmbas)],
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

        $this->registrarOperacao(
            'ferramentas.texto.duplicatas',
            ['Lista (' . count($itens) . ' itens)'],
            ['ignorar_caixa' => $ignorarCaixa, 'remover_em_branco' => $removerEmBranco],
            'Lista sem duplicatas',
            $textoLimpo
        );

        return view('ferramentas.texto.duplicatas', [
            'textoOriginal' => $texto,
            'textoLimpo' => $textoLimpo,
            'totalRemovidas' => $totalRemovidas
        ]);
    }

    // Processa a formatação de caixa e espaçamento do texto.
    public function processarFormatador(Request $request){
        $request->validate([
            'texto_input' => 'required|string',
            'acao' => 'required|string|in:maiuscula,minuscula,titulo,frase',
            'opcoes' => 'sometimes|array',
            'opcoes.*' => 'string|in:aparar_linhas,reduzir_espacos,remover_linhas_vazias',
        ]);

        $texto = $request->input('texto_input');
        $acao = $request->input('acao');
        $opcoes = array_values(array_unique($request->input('opcoes', [])));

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
            case 'frase':
                $resultado = mb_strtolower($texto, 'UTF-8');
                $resultado = preg_replace_callback(
                    '/(^|[.!?…]\s+|\R+)(\p{L})/u',
                    fn (array $partes) => $partes[1] . mb_strtoupper($partes[2], 'UTF-8'),
                    $resultado
                ) ?? $resultado;
                break;
            default:
                $resultado = $texto;
        }

        if (in_array('aparar_linhas', $opcoes, true)) {
            $resultado = preg_replace('/^[ \t]+|[ \t]+$/mu', '', $resultado) ?? $resultado;
        }

        if (in_array('reduzir_espacos', $opcoes, true)) {
            $resultado = preg_replace('/[ \t]+/u', ' ', $resultado) ?? $resultado;
        }

        if (in_array('remover_linhas_vazias', $opcoes, true)) {
            $linhas = preg_split('/\R/u', $resultado) ?: [];
            $resultado = implode("\n", array_filter($linhas, fn (string $linha) => trim($linha) !== ''));
        }

        $this->registrarOperacao(
            'ferramentas.texto.formatador',
            ['Texto de entrada (' . mb_strlen($texto, 'UTF-8') . ' caracteres)'],
            ['acao' => $acao, 'opcoes' => $opcoes],
            'Texto formatado',
            $resultado
        );

        return view('ferramentas.texto.formatador', [
            'textoOriginal' => $texto,
            'textoFormatado' => $resultado,
            'acao' => $acao,
            'opcoesSelecionadas' => $opcoes,
        ]);
    }

    private function registrarOperacao(string $toolKey, array $inputFiles, array $options, string $outputName, string $output): void
    {
        $this->historico->registrarHistorico((int) auth()->id(), [
            'tool_key' => $toolKey,
            'input_files' => $inputFiles,
            'options' => $options,
            'output_name' => $outputName,
            'output_mime_type' => 'text/plain; charset=UTF-8',
            'output_size' => strlen($output),
            'status' => 'completed',
        ]);
    }
}
