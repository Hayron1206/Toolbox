@extends('adminlte::page')

@section('title', 'Imagens para PDF')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-file-image text-danger mr-2"></i> Converter Imagens em PDF</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Selecione múltiplas imagens para unir num único documento PDF.</p>
@stop

@section('content')
{{-- Estilo CSS necessário para a ilusão do input escondido --}}
<style>
    /* Container principal do input */
    .custom-file-upload {
        position: relative;
        cursor: pointer;
    }

    /* O Input Real (Invisível mas clicável por cima) */
    .custom-file-upload input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0; /* Esconde o "Escolher ficheiros" padrão */
        cursor: pointer;
        z-index: 10; /* Garante que fica por cima */
    }

    /* O Input Falso (O que o utilizador vê) */
    .custom-file-upload .form-control-falso {
        background-color: #fff;
        cursor: pointer;
        color: #6c757d; /* Cor de placeholder */
    }

    /* Garante que o span do lixo fica acessível mesmo com o input invisível por cima */
    .input-group-append {
        position: relative;
        z-index: 20; 
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Configure e gere o seu PDF</h3>
            </div>
            <div class="card-body">
        <form action="{{ route('ferramentas.pdf.imagens_para_pdf.post') }}" method="POST" enctype="multipart/form-data" id="form-img-pdf">
            @csrf
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                {{-- LADO ESQUERDO: Formulário e Botões --}}
                <div class="col-md-6">
                    
                    {{-- 1. CAMPO: Título do Ficheiro --}}
                    <div class="form-group mb-3">
                        <label for="nome_arquivo">Nome do Ficheiro Final (Opcional)</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="nome_arquivo" name="nome_arquivo" placeholder="Ex: fotos_ferias">
                            <div class="input-group-append">
                                <span class="input-group-text text-muted">.pdf</span>
                            </div>
                        </div>
                        <small class="text-muted">Se deixar em branco: <b>img_para_pdf.pdf</b></small>
                    </div>

                    {{-- 2. CAMPO: Input de Imagens ILUSIONISTA --}}
                    <div class="form-group mb-4">
                        <label for="imagens">Escolha as Imagens (Selecione várias)</label>
                        
                        {{-- Container com a classe CSS customizada --}}
                        <div class="input-group custom-file-upload">
                            
                            {{-- O INPUT REAL (Invisível por cima) --}}
                            <input type="file" id="imagens" name="imagens[]" accept="image/*" multiple required>
                            
                            {{-- O INPUT FALSO (O que o utilizador vê) --}}
                            <input type="text" class="form-control form-control-falso" id="input-falso-texto" readonly placeholder="Clique para selecionar imagens do PC...">

                            {{-- Botão de Lixo --}}
                            <div class="input-group-append" style="cursor: pointer;" onclick="limparArquivos()" title="Limpar Tudo">
                                <span class="input-group-text bg-white text-danger">
                                    <i class="fa fa-trash"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- 3. BARRA DE PROGRESSO --}}
                    <div id="area-progresso" class="form-group d-none mt-3">
                        <label class="text-success"><i class="fa fa-spinner fa-spin mr-1"></i> A gerar PDF...</label>
                        <div class="progress" style="height: 20px;">
                            <div id="barra-progresso" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                                <span id="texto-progresso" class="font-weight-bold" style="font-size: 12px;">0%</span>
                            </div>
                        </div>
                    </div>

                    {{-- 4. BOTÃO CONVERTER --}}
                    <div class="form-group mt-3">
                        <button type="submit" id="btn-submit" class="btn btn-success shadow-sm">
                            <i class="fa fa-file-pdf mr-1"></i> Converter para PDF
                        </button>
                    </div>

                </div>

                {{-- LADO DIREITO: Lista de Arquivos --}}
                <div class="col-md-6">
                    <div class="form-group h-100">
                        <label>Imagens Selecionadas na Fila:</label>
                        <ul id="lista-arquivos" class="list-group shadow-sm" style="height: 250px; max-height: 250px; overflow-y: auto;">
                            <li class="list-group-item text-muted text-center bg-light mt-4" style="border: none;">Nenhuma imagem selecionada ainda.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </form>
            </div>
        </div>

    </div>
</div>
@stop

@section('js')
<script>
    // Conecta o evento de mudança do input real ao JavaScript
    document.getElementById('imagens').addEventListener('change', mostrarArquivos);

    function mostrarArquivos() {
        const inputReal = document.getElementById('imagens');
        const inputFalso = document.getElementById('input-falso-texto');
        const lista = document.getElementById('lista-arquivos');
        
        lista.innerHTML = ''; 
        
        // Se não tiver ficheiros, volta ao placeholder
        if (!inputReal.files || inputReal.files.length === 0) {
            lista.innerHTML = '<li class="list-group-item text-muted text-center bg-light mt-4" style="border: none;">Nenhuma imagem selecionada ainda.</li>';
            inputFalso.value = ''; // Limpa o texto falso e mostra o placeholder
            return;
        }

        // Atualiza o texto do input falso com a quantidade de ficheiros (igual ao AdminLTE)
        inputFalso.value = inputReal.files.length + ' ficheiro(s) selecionado(s)';
        // Mudar a cor do texto para preto para indicar que tem algo
        inputFalso.style.color = '#495057'; 

        // Preenche a lista do lado direito
        for (let i = 0; i < inputReal.files.length; i++) {
            const li = document.createElement('li');
            li.className = 'list-group-item py-2 text-sm';
            
            const tamanhoMB = (inputReal.files[i].size / (1024 * 1024)).toFixed(2);
            
            li.innerHTML = `<i class="fa fa-image text-primary mr-2"></i> <b>${inputReal.files[i].name}</b> <span class="float-right text-muted">${tamanhoMB} MB</span>`;
            lista.appendChild(li);
        }
    }

    function limparArquivos() {
        // Reseta o formulário
        document.getElementById('form-img-pdf').reset();
        // Força a atualização visual da lista e do input falso
        mostrarArquivos(); 
        // Restaura a cor cinza do placeholder no input falso
        document.getElementById('input-falso-texto').style.color = '#6c757d';
    }

    // --- LÓGICA DO BOTÃO SUBMIT ---
    document.getElementById('form-img-pdf').addEventListener('submit', function(e) {
        if(document.getElementById('imagens').files.length === 0) return;

        document.getElementById('btn-submit').classList.add('d-none');
        document.getElementById('area-progresso').classList.remove('d-none');

        let barra = document.getElementById('barra-progresso');
        let texto = document.getElementById('texto-progresso');
        let width = 0;

        let intervalo = setInterval(function() {
            if (width >= 90) {
                clearInterval(intervalo);
            } else {
                width += Math.floor(Math.random() * 15) + 5; 
                if(width > 90) width = 90;
                
                barra.style.width = width + '%';
                barra.setAttribute('aria-valuenow', width);
                texto.innerText = width + '%';
            }
        }, 400);

        setTimeout(function() {
            barra.style.width = '100%';
            texto.innerText = 'Concluído!';
            
            setTimeout(function() {
                document.getElementById('btn-submit').classList.remove('d-none');
                document.getElementById('area-progresso').classList.add('d-none');
                barra.style.width = '0%';
                texto.innerText = '0%';
                limparArquivos();
            }, 3000); 
            
        }, 4000);
    });
</script>
@stop