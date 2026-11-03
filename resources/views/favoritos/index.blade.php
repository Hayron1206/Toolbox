@extends('adminlte::page')

@section('title', 'Ferramentas favoritas')

@section('content_header')
    <x-tool-header icon="fas fa-star" title="Ferramentas favoritas" description="Acesse rapidamente as ferramentas que você marcou como favoritas." />
@stop

@section('content')
    @if (session('status'))
        <x-system-notification type="success" title="Pronto" :message="session('status')" />
    @endif

    @if ($favoritos->isEmpty())
        <x-tool-card title="Sua lista está vazia">
            <p class="text-muted mb-3">Marque uma ferramenta como favorita para encontrá-la aqui.</p>
            <a href="{{ route('ferramentas.imagem.comprimir') }}" class="btn btn-primary">
                <i class="fas fa-compress-arrows-alt mr-1"></i> Abrir Comprimir Imagens
            </a>
        </x-tool-card>
    @else
        <div class="row">
            @foreach ($favoritos as $favorito)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="text-warning mb-3" style="font-size: 2rem">
                                <i class="{{ $favorito['icon'] }}"></i>
                            </div>
                            <h5 class="font-weight-bold">{{ $favorito['name'] }}</h5>
                            <p class="text-muted flex-grow-1">{{ $favorito['description'] }}</p>
                            <a href="{{ route($favorito['route']) }}" class="btn btn-primary">
                                <i class="fas fa-arrow-right mr-1"></i> Abrir ferramenta
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@stop
