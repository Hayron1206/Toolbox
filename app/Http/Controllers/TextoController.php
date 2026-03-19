<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TextoController extends Controller
{
    // Exibe as views
    public function comparador() { return view('ferramentas.texto.comparador'); }
    public function limpador() { return view('ferramentas.texto.limpador'); }
    public function duplicatas() { return view('ferramentas.texto.duplicatas'); }
    public function separador() { return view('ferramentas.texto.separador'); }

    // Métodos para processar os dados (Backend)
    public function processarLimpador(Request $request)
    {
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
}