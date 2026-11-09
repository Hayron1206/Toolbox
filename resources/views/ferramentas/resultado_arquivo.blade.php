@extends('layouts.toolbox')

@section('title', $titulo)

@section('content_header')
    <x-tool-header :icon="$icone" :title="$titulo" :color="$tema" />
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <x-tool-card :theme="$tema" padding="p-4 p-md-5">
                <div class="text-center">
                    <div class="mb-3 text-{{ $tema }}" style="font-size: 4rem;">
                        <i class="{{ $icone }}"></i>
                    </div>
                    <h2 class="h4">Seu arquivo foi gerado</h2>
                    @if ($previewUrl)
                        <div class="mb-4">
                            <img src="{{ $previewUrl }}" alt="Pré-visualização do QR Code gerado" class="img-fluid border rounded p-2 bg-white" style="max-width: 300px; max-height: 300px;">
                        </div>
                    @endif
                    <p class="text-muted mb-4 text-break">{{ $nomeArquivo }}</p>

                    <a href="{{ $downloadUrl }}" class="btn btn-{{ $tema }} btn-lg px-4 mb-4">
                        <i class="fas fa-download mr-2"></i> Baixar arquivo
                    </a>

                    <hr>
                    <p class="text-muted small mb-0">Você pode baixar o arquivo novamente sempre que precisar.</p>
                    <a href="{{ $retornoUrl }}" class="btn btn-link mt-4">
                        <i class="fas fa-redo mr-1"></i> Usar a ferramenta novamente
                    </a>
                </div>
            </x-tool-card>
        </div>
    </div>
@stop


