@extends('layouts.toolbox')

@section('title', 'Juntar PDFs')

@section('content_header')
    <x-tool-header
        icon="fas fa-file-pdf"
        title="Juntar PDFs"
        description="Una vários ficheiros PDF em um único documento na ordem selecionada."
        color="danger"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('error'))
                <x-system-notification type="error" title="Não foi possível juntar os PDFs" :message="session('error')" />
            @endif
            <x-validation-errors />

            <x-tool-card theme="danger" padding="p-4">
                <h5 class="text-danger mb-3"><i class="fas fa-layer-group mr-2"></i> Unir Vários Arquivos PDF</h5>
                <p class="text-muted mb-4">Selecione os PDFs, veja a pré-visualização das páginas e arraste os itens para definir a ordem final do documento.</p>

                <form id="formJuntarPdf" action="{{ route('ferramentas.pdf.juntar.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <x-pdf-upload />
                    <x-adminlte-input
                        name="nome_arquivo"
                        type="text"
                        label="Nome do arquivo (opcional)"
                        maxlength="100"
                        value="{{ old('nome_arquivo') }}"
                        placeholder="pdf_unido"
                    />
                    <small class="form-text text-muted mb-3">A extensão .pdf será adicionada automaticamente.</small>
                    <x-pdf-queue />

                    <div class="d-flex justify-content-center mt-2">
                        <button type="submit" id="btnSubmit" class="btn btn-danger btn-lg px-5">
                            <i class="fas fa-magic mr-2"></i> UNIR PDFs E SALVAR
                        </button>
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

