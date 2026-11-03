<?php

namespace App\Http\Controllers;

use App\Models\UserFavorite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserFavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $catalogo = config('toolbox.tools');
        $favoritos = $request->user()->favorites()->latest()->get()
            ->map(function (UserFavorite $favorite) use ($catalogo) {
                $toolKey = $this->normalizarToolKey($favorite->tool_key);
                $ferramenta = $catalogo[$toolKey] ?? null;

                return $ferramenta ? [...$ferramenta, 'key' => $toolKey] : null;
            })
            ->filter()
            ->unique('key')
            ->values();

        return view('favoritos.index', compact('favoritos'));
    }

    public function store(Request $request, string $toolKey): RedirectResponse
    {
        $toolKey = $this->validarToolKey($toolKey);
        if ($toolKey === 'ferramentas.imagem.comprimir') {
            $request->user()->favorites()->where('tool_key', 'imagem.comprimir')->delete();
        }

        UserFavorite::firstOrCreate([
            'user_id' => $request->user()->id,
            'tool_key' => $toolKey,
        ]);

        $name = config('toolbox.tools')[$toolKey]['name'] ?? $toolKey;
        return back()->with('status', $name . ' foi adicionado aos favoritos.');
    }

    public function destroy(Request $request, string $toolKey): RedirectResponse
    {
        $toolKey = $this->validarToolKey($toolKey);
        $request->user()->favorites()->where('tool_key', $toolKey)->delete();
        if ($toolKey === 'ferramentas.imagem.comprimir') {
            $request->user()->favorites()->where('tool_key', 'imagem.comprimir')->delete();
        }

        $name = config('toolbox.tools')[$toolKey]['name'] ?? $toolKey;
        return back()->with('status', $name . ' foi removido dos favoritos.');
    }

    private function validarToolKey(string $toolKey): string
    {
        $toolKey = $this->normalizarToolKey($toolKey);
        abort_unless(array_key_exists($toolKey, config('toolbox.tools', [])), 404);

        return $toolKey;
    }

    private function normalizarToolKey(string $toolKey): string
    {
        return match ($toolKey) {
            'imagem.comprimir' => 'ferramentas.imagem.comprimir',
            default => $toolKey,
        };
    }
}
