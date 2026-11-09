@extends('layouts.toolbox')

@section('title', 'Comprimir Imagens')

@section('content_header')
    <x-tool-header icon="fas fa-compress-arrows-alt" title="Comprimir Imagens" description="Reduza o tamanho dos arquivos ajustando a qualidade das imagens." />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <x-tool-card title="Escolha as imagens e ajuste a qualidade">
                <form action="{{ route('ferramentas.imagem.comprimir.post') }}" method="POST" enctype="multipart/form-data" id="form-img-comp">
                    @csrf
                    <x-validation-errors />
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="modo-lote" name="lote" value="1" @checked(old('lote'))>
                        <label class="custom-control-label" for="modo-lote">Comprimir várias imagens em lote e baixar em ZIP</label>
                    </div>
                    <x-single-image-upload :multiple="(bool) old('lote')" :name="old('lote') ? 'imagens[]' : 'imagem'" />
                    <x-image-quality-control />
                    <x-processing-progress theme="primary" label="A comprimir e a processar..." />

                    <div class="d-flex justify-content-center mt-4">
                        <button type="submit" id="btn-submit" class="btn btn-primary btn-lg px-5 shadow-sm">
                            <i class="fas fa-compress mr-1"></i> <span id="texto-botao-comprimir">Comprimir e Baixar</span>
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
