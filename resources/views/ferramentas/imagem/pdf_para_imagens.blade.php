@extends('adminlte::page')

@section('title', 'PDF para Imagens')

@section('content_header')
    <x-tool-header icon="fas fa-file-export" title="Converter PDF em Imagens" description="Extraia as páginas de um ou mais PDFs como imagens sem trancar a página." />
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <x-tool-card>
                <form id="formPdf" action="{{ route('ferramentas.imagem.pdf_para_imagens.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div id="mensagemErro" class="alert alert-danger" style="display: none;"></div>
                    <x-pdf-to-images-upload />
                    <x-pdf-output-format />

                    <div class="form-group mt-5 text-center">
                        <button type="submit" id="btnSubmit" class="btn btn-primary btn-lg shadow-sm px-5">
                            <i class="fas fa-magic mr-2"></i> Converter Lote
                        </button>
                        <x-process-loading />
                    </div>
                </form>
            </x-tool-card>
        </div>
    </div>
@stop

@section('js')
    @vite('resources/js/app.js')
@stop
