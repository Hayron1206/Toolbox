@extends('adminlte::page')

@section('title', 'Juntar PDFs')

@section('content_header')
    <h1><i class="fas fa-file-pdf mr-2 text-danger"></i> Juntar PDFs</h1>
    <p class="text-muted mt-2">Una vários ficheiros PDF em um único documento na ordem selecionada.</p>
@stop

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        
        @if ($errors->any())
            <x-adminlte-alert theme="danger" title="Atenção!" dismissable>
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </x-adminlte-alert>
        @endif

        {{-- Caixa Branca Simples (Sem o componente x-adminlte-card) --}}
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body p-4">
                
                {{-- Título interno para manter o contexto --}}
                <h5 class="text-danger mb-3"><i class="fas fa-layer-group mr-2"></i> Unir Vários Arquivos PDF</h5>
                
                <p class="text-muted mb-4">Selecione os ficheiros PDF que deseja unir. A ordem em que os ficheiros forem selecionados será a ordem final no documento.</p>

                <form id="formJuntarPdf" action="{{ route('ferramentas.pdf.juntar.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <x-adminlte-input-file id="pdfFiles" name="pdfs[]" label="Selecione os PDFs" placeholder="Escolher ficheiros..." 
                        legend="Procurar" multiple accept=".pdf">
                        <x-slot name="prependSlot">
                            <div class="input-group-text bg-danger">
                                <i class="fas fa-upload"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input-file>

                    {{-- Lista onde os ficheiros vão aparecer --}}
                    <ul id="listaFicheiros" class="list-group mb-4 d-none">
                        {{-- O Javascript vai injetar as <li> aqui --}}
                    </ul>

                    {{-- Progress Bar (Oculta por padrão) --}}
                    <div id="barraProgresso" class="d-none mb-4">
                        <p class="text-center mb-1 text-muted text-sm font-weight-bold">
                            <i class="fas fa-spinner fa-spin mr-1"></i> A processar e a unir os PDFs...
                        </p>
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-2">
                        <button type="submit" id="btnSubmit" class="btn btn-danger btn-lg px-5">
                            <i class="fas fa-magic mr-2"></i> UNIR PDFs E SALVAR
                        </button>
                    </div>
                </form>

            </div>
        </div>
        
    </div>
</div>
@stop

@section('plugins.BsCustomFileInput', true)

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('pdfFiles');
        const listaFicheiros = document.getElementById('listaFicheiros');
        const form = document.getElementById('formJuntarPdf');
        const barraProgresso = document.getElementById('barraProgresso');
        const btnSubmit = document.getElementById('btnSubmit');

        // 1. Mostrar a lista de ficheiros selecionados
        if (fileInput) {
            fileInput.addEventListener('change', function() {
                listaFicheiros.innerHTML = ''; 
                
                if (this.files.length > 0) {
                    listaFicheiros.classList.remove('d-none'); 
                    
                    Array.from(this.files).forEach(file => {
                        let tamanhoMB = (file.size / 1024 / 1024).toFixed(2);
                        
                        let li = document.createElement('li');
                        li.className = 'list-group-item d-flex justify-content-between align-items-center py-2';
                        li.innerHTML = `
                            <span class="text-truncate" style="max-width: 80%;">
                                <i class="fas fa-file-pdf text-danger mr-2"></i> ${file.name}
                            </span> 
                            <span class="badge badge-secondary badge-pill">${tamanhoMB} MB</span>
                        `;
                        listaFicheiros.appendChild(li);
                    });
                } else {
                    listaFicheiros.classList.add('d-none'); 
                }
            });
        }

        // 2. Animação de Carregamento no Submit
        if (form) {
            form.addEventListener('submit', function() {
                if (fileInput.files.length > 0) {
                    barraProgresso.classList.remove('d-none');
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> PROCESSANDO...';
                    
                    setTimeout(() => {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = '<i class="fas fa-magic mr-2"></i> UNIR PDFs E SALVAR';
                        barraProgresso.classList.add('d-none');
                    }, 4000); 
                }
            });
        }
    });
</script>
@stop