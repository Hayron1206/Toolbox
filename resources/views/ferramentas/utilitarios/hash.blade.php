@extends('layouts.toolbox')

@section('title', 'Calculadora Hash')

@section('content_header')
    <x-tool-header
        icon="fas fa-fingerprint"
        title="Calculadora Hash"
        description="Calcule os hashes MD5 e SHA-256 dos seus arquivos."
        color="primary"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('error'))
                <x-system-notification type="error" title="Não foi possível calcular os hashes" :message="session('error')" />
            @endif
            <x-validation-errors />

            <x-tool-card title="Selecione os arquivos" icon="fas fa-fingerprint">
                <form action="{{ route('ferramentas.utilitarios.hash.post') }}" method="POST" enctype="multipart/form-data" id="form-calculadora-hash">
                    @csrf

                    <x-adminlte-input-file
                        id="arquivos-hash"
                        name="arquivos[]"
                        label="Arquivos para analisar (até 20)"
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
                    <small id="hash-file-count" class="form-text text-muted" aria-live="polite">0 arquivos selecionados</small>
                    <small class="form-text text-muted mb-3">Cada arquivo pode ter até 20 MB. Os arquivos não são armazenados.</small>

                    <div class="d-flex justify-content-center mt-3">
                        <x-adminlte-button
                            type="submit"
                            label="Calcular hashes"
                            theme="primary"
                            icon="fas fa-fingerprint"
                            class="btn-lg px-4"
                        />
                    </div>
                </form>
            </x-tool-card>
        </div>
    </div>

    @if (count($hashes))
        <div class="row mt-4">
            <div class="col-12">
                <x-tool-card title="Resultados" icon="fas fa-list">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Arquivo</th>
                                    <th>MD5</th>
                                    <th>SHA-256</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hashes as $hash)
                                    <tr>
                                        <td>{{ $hash['nome'] }}</td>
                                        <td><code style="word-break: break-all;">{{ $hash['md5'] }}</code></td>
                                        <td><code style="word-break: break-all;">{{ $hash['sha256'] }}</code></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-tool-card>
            </div>
        </div>
    @endif
@stop

@section('plugins.BsCustomFileInput', true)

@section('js')
    @vite('resources/js/app.js')
@stop
