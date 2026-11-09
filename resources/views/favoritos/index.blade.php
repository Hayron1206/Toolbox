@extends('layouts.toolbox')

@section('title', 'Ferramentas favoritas')

@section('content_header')
    <x-tool-header icon="fas fa-star" title="Ferramentas favoritas" description="Acesse rapidamente as ferramentas que você marcou como favoritas." />
@stop

@section('content')
    @if (session('status'))
        <x-system-notification type="success" title="Pronto" :message="session('status')" />
    @endif

    @if ($favoritos->isEmpty())
        <x-tool-card>
            <div class="text-center py-4 py-md-5">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-muted mb-3" style="width: 88px; height: 88px;">
                    <i class="far fa-star fa-3x" aria-hidden="true"></i>
                </div>
                <h4 class="mb-2">Sua lista está vazia</h4>
                <p class="text-muted mb-0">As ferramentas que você marcar como favoritas aparecerão aqui.</p>
            </div>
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

