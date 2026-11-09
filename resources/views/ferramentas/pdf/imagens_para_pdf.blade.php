@extends('layouts.toolbox')

@section('title', 'Imagens para PDF')

@section('content_header')
    <x-tool-header
        icon="fas fa-file-image"
        title="Converter Imagens em PDF"
        description="Selecione múltiplas imagens para unir num único documento PDF."
        color="danger"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <x-tool-card title="Configure e gere o seu PDF">
                <form action="{{ route('ferramentas.pdf.imagens_para_pdf.post') }}" method="POST" enctype="multipart/form-data" id="form-img-pdf">
                    @csrf
                    <x-validation-errors />

                    <x-pdf-page-options />
                    <x-image-upload />

                    <div id="area-progresso" class="form-group d-none mt-3">
                        <label class="text-success"><i class="fa fa-spinner fa-spin mr-1"></i> A gerar PDF...</label>
                        <div class="progress" style="height: 20px;">
                            <div id="barra-progresso" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                                <span id="texto-progresso" class="font-weight-bold" style="font-size: 12px;">0%</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" id="btn-submit" class="btn btn-success shadow-sm">
                            <i class="fa fa-file-pdf mr-2"></i> Converter para PDF
                        </button>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <x-image-queue />
                        </div>
                    </div>
                </form>
            </x-tool-card>
        </div>
    </div>
@stop

@section('js')
    @vite('resources/js/app.js')
@stop
