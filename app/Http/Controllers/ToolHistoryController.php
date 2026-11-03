<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use App\Services\ArquivoResultadoService;

class ToolHistoryController extends Controller
{
    public function __construct(private readonly ArquivoResultadoService $resultados)
    {
    }

    public function index(Request $request): View
    {
        $catalogo = config('toolbox.tools', []);
        $todos = collect($this->resultados->historico((int) $request->user()->id))
            ->map(function (array $entry) use ($catalogo) {
                $entry['tool_name'] = $catalogo[$entry['tool_key']]['name'] ?? $entry['tool_key'];
                return $entry;
            })
            ->values();
        $porPagina = 15;
        $pagina = LengthAwarePaginator::resolveCurrentPage();
        $historicos = new LengthAwarePaginator(
            $todos->forPage($pagina, $porPagina)->values(),
            $todos->count(),
            $porPagina,
            $pagina,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('historico.index', [
            'historicos' => $historicos,
        ]);
    }

    public function destroy(Request $request, string $token): RedirectResponse
    {
        if (!$this->resultados->apagarHistorico((int) $request->user()->id, $token)) {
            abort(404);
        }

        return back()->with('status', 'O item foi removido do histórico e o arquivo associado, quando existente, foi apagado.');
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        $this->resultados->limparHistorico((int) $request->user()->id);

        return back()->with('status', 'O histórico foi apagado e os arquivos associados foram removidos.');
    }
}
