@extends('layouts.toolbox')

@section('title', 'Renomeador em massa')

@section('content_header')
    <x-tool-header
        icon="fas fa-edit"
        title="Renomeador em massa"
        description="Crie cópias de vários arquivos com prefixo e numeração sequencial."
        color="primary"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('error'))
                <x-system-notification type="error" title="Não foi possível renomear os arquivos" :message="session('error')" />
            @endif
            <x-validation-errors />

            <x-tool-card title="Arquivos e padrão de nomes" icon="fas fa-edit">
                <form action="{{ route('ferramentas.utilitarios.renomeador.post') }}" method="POST" enctype="multipart/form-data" id="form-renomeador">
                    @csrf

                    <x-adminlte-input-file
                        id="arquivos-renomeador"
                        name="arquivos[]"
                        label="Arquivos para renomear (até 20)"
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
                    <small class="form-text text-muted mb-3">Cada arquivo pode ter até 20 MB. Os originais permanecem inalterados; as cópias serão entregues em um ZIP.</small>

                    <div class="form-row">
                        <div class="col-md-8">
                            <x-adminlte-input
                                id="prefixo"
                                name="prefixo"
                                label="Prefixo"
                                maxlength="50"
                                value="{{ old('prefixo', 'arquivo') }}"
                                placeholder="Ex.: documento"
                                required
                            />
                        </div>
                        <div class="col-md-4">
                            <x-adminlte-input
                                id="inicio"
                                name="inicio"
                                type="number"
                                label="Numeração inicial"
                                min="1"
                                max="999999"
                                value="{{ old('inicio', 1) }}"
                                required
                            />
                        </div>
                    </div>
                    <small class="form-text text-muted mb-3">Os nomes serão formados como prefixo_001, prefixo_002 etc., mantendo a extensão original.</small>

                    <div class="d-flex justify-content-center mt-3">
                        <x-adminlte-button
                            type="submit"
                            label="Renomear e criar ZIP"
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
