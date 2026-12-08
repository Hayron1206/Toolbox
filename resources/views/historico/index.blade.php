@extends('layouts.toolbox')

@section('title', 'Histórico de operações')

@section('content_header')
    <x-tool-header icon="fas fa-history" title="Histórico de operações" description="Veja as operações realizadas nas ferramentas do Toolbox." />
@stop

@section('content')
    @if (session('status'))
        <x-system-notification type="success" title="Pronto" :message="session('status')" />
    @endif

    <x-adminlte-alert theme="info" title="Retenção do histórico">
        Os registros do histórico expiram após 30 dias. Ao apagar um registro manualmente, o arquivo associado também é removido.
    </x-adminlte-alert>

    @if ($historicos->isNotEmpty())
        <div class="d-flex justify-content-end mb-3">
            <form action="{{ route('historico.destroy_all') }}" method="POST">
                @csrf
                @method('DELETE')

                <x-adminlte-button
                    type="button"
                    label="Apagar todo o histórico"
                    theme="danger"
                    icon="fas fa-trash-alt"
                    data-toggle="modal"
                    data-target="#modal-confirm-delete-all"
                />

                <x-adminlte-modal
                    id="modal-confirm-delete-all"
                    title="Confirmação de exclusão"
                    theme="danger"
                    icon="fas fa-exclamation-triangle"
                    v-centered
                >
                    <p>Tem certeza de que deseja apagar todo o histórico e os arquivos associados? Esta ação não pode ser desfeita.</p>

                    <x-slot name="footerSlot">
                        <x-adminlte-button theme="secondary" label="Cancelar" data-dismiss="modal" />
                        <x-adminlte-button theme="danger" label="Apagar" type="submit" />
                    </x-slot>
                </x-adminlte-modal>
            </form>
        </div>
    @endif

    <x-tool-card title="Operações recentes">
        @if ($historicos->isEmpty())
            <p class="text-muted mb-0">Ainda não há operações registradas. Use uma ferramenta para começar.</p>
        @else
            @php
                $rotulosOpcoes = [
                    'acao' => 'Ação',
                    'apenas_numeros' => 'Somente números',
                    'background' => 'Fundo',
                    'batch' => 'Processamento em lote',
                    'category' => 'Categoria',
                    'date' => 'Data de modificação',
                    'format' => 'Formato',
                    'formats' => 'Formatos',
                    'folders' => 'Pastas de destino',
                    'group_by' => 'Agrupar por',
                    'height' => 'Altura',
                    'ignorar_caixa' => 'Ignorar maiúsculas e minúsculas',
                    'initial_letter' => 'Letra inicial',
                    'orientation' => 'Orientação',
                    'opcoes' => 'Ajustes',
                    'page_size' => 'Tamanho da página',
                    'prefix' => 'Prefixo',
                    'quality' => 'Qualidade',
                    'quiet_zone_modules' => 'Margem do QR Code',
                    'remover_em_branco' => 'Remover linhas em branco',
                    'start_number' => 'Número inicial',
                    'tamanho_grupo' => 'Tamanho dos grupos',
                    'width' => 'Largura',
                ];
                $valoresOpcoes = [
                    'aparar_linhas' => 'Aparar linhas',
                    'baixa' => 'Baixa',
                    'branco' => 'Branco',
                    'compacta' => 'Compacta',
                    'equilibrada' => 'Equilibrada',
                    'extension' => 'Extensão',
                    'jpeg' => 'JPG',
                    'jpg' => 'JPG',
                    'media' => 'Média',
                    'reduzir_espacos' => 'Reduzir espaços',
                    'remover_linhas_vazias' => 'Remover linhas vazias',
                    'alta' => 'Alta',
                ];
            @endphp
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Ferramenta</th>
                            <th>Entrada</th>
                            <th>Resultado</th>
                            <th>Opções</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($historicos as $historico)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($historico['created_at'])->setTimezone(config('app.timezone'))->format('d/m/Y H:i') }}</td>
                                <td>{{ $historico['tool_name'] }}</td>
                                <td>{{ implode(', ', $historico['input_files'] ?? []) }}</td>
                                <td>{{ $historico['output_name'] }}</td>
                                <td>
                                    @php
                                        $opcoesVisiveis = collect($historico['options'] ?? [])
                                            ->map(function ($valor, $chave) use ($rotulosOpcoes, $valoresOpcoes) {
                                                if ($chave === 'folders' && is_array($valor)) {
                                                    $valor = collect($valor)->values()->implode(', ');
                                                } elseif (is_array($valor)) {
                                                    $valor = collect($valor)
                                                        ->map(function ($item) use ($valoresOpcoes) {
                                                            if (is_bool($item)) {
                                                                return $item ? 'Sim' : 'Não';
                                                            }

                                                            if (is_string($item)) {
                                                                return $valoresOpcoes[$item] ?? strtoupper($item);
                                                            }

                                                            return is_scalar($item)
                                                                ? (string) $item
                                                                : json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
                                                        })
                                                        ->implode(', ');
                                                } elseif ($chave === 'orientation') {
                                                    $valor = ['P' => 'Retrato', 'L' => 'Paisagem'][$valor] ?? $valor;
                                                } elseif ($chave === 'page_size') {
                                                    $valor = ['personalizada' => 'Personalizada', 'LETTER' => 'Carta', 'LEGAL' => 'Ofício'][$valor] ?? $valor;
                                                } elseif ($chave === 'group_by') {
                                                    $valor = $valoresOpcoes[$valor] ?? $valor;
                                                } elseif ($chave === 'format') {
                                                    $valor = $valoresOpcoes[$valor] ?? strtoupper($valor);
                                                } elseif (is_string($valor)) {
                                                    $valor = $valoresOpcoes[$valor] ?? $valor;
                                                }

                                                if (is_bool($valor)) {
                                                    $valor = $valor ? 'Sim' : 'Não';
                                                }

                                                $rotulo = $rotulosOpcoes[$chave] ?? ucfirst(str_replace('_', ' ', $chave));

                                                return $rotulo . ': ' . $valor;
                                            })
                                            ->implode(', ');
                                    @endphp
                                    {{ $opcoesVisiveis ?: '—' }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center flex-nowrap">
                                        @if (!empty($historico['result_token']))
                                            <a href="{{ route('ferramentas.resultado_arquivo.download', $historico['result_token']) }}" class="btn btn-sm btn-outline-primary mr-2">
                                                <i class="fas fa-download mr-1"></i> Download
                                            </a>
                                        @endif
                                        <form action="{{ route('historico.destroy', $historico['id'] ?? $historico['result_token']) }}" method="POST" class="mb-0" onsubmit="return confirm('Apagar este item e o arquivo associado?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt mr-1"></i> Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $historicos->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </x-tool-card>
@stop

