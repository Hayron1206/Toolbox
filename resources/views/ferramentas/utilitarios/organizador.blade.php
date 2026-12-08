@extends('layouts.toolbox')

@section('title', 'Organizador de arquivos')

@section('content_header')
    <x-tool-header
        icon="fas fa-folder-open"
        title="Organizador de arquivos"
        description="Agrupe arquivos em pastas usando o critério que preferir."
        color="primary"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('error'))
                <x-system-notification type="error" title="Não foi possível organizar os arquivos" :message="session('error')" />
            @endif
            <x-validation-errors />

            <x-tool-card title="Selecione os arquivos para organizar" icon="fas fa-folder-open">
                <form action="{{ route('ferramentas.utilitarios.organizador.post') }}" method="POST" enctype="multipart/form-data" id="form-organizador">
                    @csrf

                    <x-adminlte-input-file
                        id="arquivos-organizador"
                        name="arquivos[]"
                        label="Arquivos (até 20)"
                        placeholder="Escolha os arquivos..."
                        legend="Procurar"
                        :multiple="true"
                        required
                    >
                        <x-slot name="prependSlot">
                            <div class="input-group-text bg-primary">
                                <i class="fas fa-upload"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input-file>
                    <small class="form-text text-muted mb-3">Cada arquivo pode ter até 20 MB. Os originais permanecem inalterados; o ZIP contém cópias dos arquivos selecionados.</small>

                    <x-adminlte-select id="agrupamento-organizador" name="group_by" label="Agrupar arquivos por">
                        <option value="extension" @selected(old('group_by', 'extension') === 'extension')>Extensão</option>
                        <option value="category" @selected(old('group_by') === 'category')>Categoria do arquivo</option>
                        <option value="date" @selected(old('group_by') === 'date')>Data de modificação</option>
                        <option value="initial_letter" @selected(old('group_by') === 'initial_letter')>Letra inicial do nome</option>
                    </x-adminlte-select>
                    <small class="form-text text-muted mb-3">A opção de data usa a última modificação informada pelo navegador. Você pode personalizar o nome de cada pasta na prévia.</small>

                    <div id="organizador-preview" class="mt-4 d-none" aria-live="polite">
                        <h5>Prévia dos arquivos</h5>
                        <p id="organizador-total" class="text-muted mb-3"></p>
                        <div id="organizador-grupos"></div>
                    </div>
                    <div id="organizador-metadata"></div>

                    <x-adminlte-input
                        id="nome-arquivo-organizador"
                        name="nome_arquivo"
                        label="Nome do arquivo ZIP"
                        maxlength="100"
                        value="{{ old('nome_arquivo', 'arquivos_organizados') }}"
                        placeholder="Ex.: arquivos_organizados"
                        required
                    />
                    <small class="form-text text-muted mb-3">A extensão .zip será adicionada automaticamente.</small>

                    <div class="d-flex justify-content-center mt-3">
                        <x-adminlte-button
                            type="submit"
                            label="Organizar e criar ZIP"
                            theme="primary"
                            icon="fas fa-file-archive"
                            class="btn-lg px-4"
                        />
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
