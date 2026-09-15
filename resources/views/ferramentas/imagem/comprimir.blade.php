@extends('adminlte::page')

@section('title', 'Comprimir Imagem')

@section('content_header')
    <x-tool-header icon="fas fa-compress-arrows-alt" title="Comprimir Imagem" description="Reduza o tamanho do ficheiro da sua imagem ajustando a qualidade." />
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <x-tool-card title="Escolha a imagem e ajuste a qualidade">
                <form action="{{ route('ferramentas.imagem.comprimir.post') }}" method="POST" enctype="multipart/form-data" id="form-img-comp">
                    @csrf
                    <x-validation-errors />
                    <x-single-image-upload />
                    <x-image-quality-control />
                    <x-processing-progress theme="primary" label="A comprimir e a processar..." />

                    <div class="form-group mt-4">
                        <button type="submit" id="btn-submit" class="btn btn-primary shadow-sm">
                            <i class="fas fa-compress mr-1"></i> Comprimir e Baixar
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
