@extends('layouts.toolbox')

@section('title', 'Compactar Arquivos em ZIP')

@section('content_header')
    <x-tool-header icon="fas fa-file-archive" title="Compactar Arquivos em ZIP" description="Reúna arquivos em um único ZIP para guardar ou compartilhar." />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <x-tool-card title="Selecione os arquivos e configure o ZIP">
                <form action="{{ route('ferramentas.utilitarios.compactar_zip.post') }}" method="POST" enctype="multipart/form-data" id="form-compactar-zip">
                    @csrf
                    <x-validation-errors />
                    <div class="form-group">
                        <label for="arquivos">Arquivos a compactar (até 20)</label>
                        <div class="custom-file">
                            <x-file-upload id="arquivos" name="arquivos[]" multiple required class="custom-file-input" />
                            <label class="custom-file-label" for="arquivos">Selecione os arquivos...</label>
                        </div>
                    </div>
                    <small class="form-text text-muted mb-3">Cada arquivo pode ter até 20 MB.</small>
                    <div class="form-group">
                        <label for="nome">Nome do ZIP (opcional)</label>
                        <input type="text" class="form-control" id="nome" name="nome" maxlength="60" value="{{ old('nome') }}" placeholder="arquivos">
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm">
                            <i class="fas fa-file-archive mr-2"></i> Criar arquivo ZIP
                        </button>
                    </div>
                </form>
            </x-tool-card>
        </div>
    </div>
@stop

@section('plugins.BsCustomFileInput', true)
