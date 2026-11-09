@extends('layouts.toolbox')

@section('title', 'PDF para Imagens')

@section('content_header')
    <x-tool-header
        icon="fas fa-file-export"
        title="Converter PDF em Imagens"
        description="Extraia as páginas de um ou vários PDFs em imagens JPG, PNG ou WEBP."
        color="primary"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('error'))
                <x-system-notification
                    type="error"
                    title="Não foi possível converter os PDFs"
                    :message="session('error')"
                />
            @endif

            <x-validation-errors />

            <x-tool-card
                title="Selecione os PDFs e configure a conversão"
                icon="fas fa-file-image"
                theme="primary"
                padding="p-4"
            >
                <form
                    id="formPdf"
                    action="{{ route('ferramentas.imagem.pdf_para_imagens.post') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <x-pdf-upload id="pdfs" :show-reorder-hint="false" />
                    <small class="form-text text-muted mb-4">
                        Você pode selecionar vários PDFs. Cada arquivo pode ter até 20 MB.
                    </small>

                    <x-pdf-output-format />

                    <div class="d-flex justify-content-center mt-4">
                        <button
                            type="submit"
                            id="btnSubmit"
                            class="btn btn-primary btn-lg shadow-sm px-5"
                        >
                            <i class="fas fa-file-image mr-2" aria-hidden="true"></i>
                            Converter PDFs em imagens
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <x-process-loading />
                    </div>
                </form>
            </x-tool-card>
        </div>
    </div>
@stop

@section('plugins.BsCustomFileInput', true)

@section('js')
    @vite('resources/js/app.js')
@stop
