@extends('layouts.toolbox')

@section('title', 'Comprimir PDF')

@section('content_header')
    <x-tool-header
        icon="fas fa-file-pdf"
        title="Comprimir PDF"
        description="Reduza o tamanho do seu arquivo PDF escolhendo o nível de compressão."
        color="danger"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('error'))
                <x-system-notification type="error" title="Não foi possível comprimir o PDF" :message="session('error')" />
            @endif
            <x-validation-errors />

            <x-tool-card theme="danger" padding="p-4">
                <form
                    action="{{ route('ferramentas.pdf.comprimir.post') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="form-comprimir-pdf"
                >
                    @csrf

                    <x-pdf-upload
                        id="pdf"
                        name="pdf"
                        label="Selecione o arquivo PDF"
                        placeholder="Escolha um arquivo PDF..."
                        accept=".pdf,application/pdf"
                        :multiple="false"
                        required
                        :show-reorder-hint="false"
                    />

                    <x-pdf-compress
                        name="qualidade"
                        label="Nível de compressão"
                        :options="[
                            'alta' => 'Alta qualidade',
                            'media' => 'Equilibrada',
                            'baixa' => 'Maior compressão',
                        ]"
                    />

                    <div class="d-flex justify-content-center mt-4">
                        <button type="submit" id="btn-submit" class="btn btn-danger btn-lg px-5 shadow-sm">
                            <i class="fas fa-compress-alt mr-2"></i> Comprimir PDF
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
