@extends('layouts.toolbox')

@section('title', 'Redimensionar Imagem')

@section('content_header')
    <x-tool-header icon="fas fa-compress" title="Redimensionar Imagem" description="Altere as dimensões de uma imagem mantendo o controle sobre o tamanho final." />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <x-tool-card title="Altere a largura e altura da sua imagem">
                <form action="{{ route('ferramentas.imagem.redimensionar.post') }}" method="POST" enctype="multipart/form-data" class="form-redimensionar-imagem">
                    @csrf
                    <x-validation-errors />
                    <div class="row h-100">
                        <div class="col-lg-7 mb-4 mb-lg-0 d-flex">
                            <x-image-resize-preview />
                        </div>
                        <div class="col-lg-5">
                            <x-image-resize-controls />
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-download mr-2"></i> Redimensionar e Baixar
                        </button>
                    </div>
                </form>
            </x-tool-card>
        </div>
    </div>
@stop

@section('js')
    @vite('resources/js/app.js')
@stop
