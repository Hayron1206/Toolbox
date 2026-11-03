<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $favoritos = auth()->user()->favorites()
            ->pluck('tool_key')
            ->map(fn (string $toolKey) => $toolKey === 'imagem.comprimir' ? 'ferramentas.imagem.comprimir' : $toolKey)
            ->all();

        return view('home', compact('favoritos'));
    }
}
