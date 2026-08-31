@extends('adminlte::page')

@section('title', 'Comprimir Imagem')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-compress-arrows-alt text-primary mr-2"></i> Comprimir Imagem</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Reduza o tamanho do ficheiro da sua imagem ajustando a qualidade.</p>
@stop

@section('content')
<style>
    .custom-file-upload { position: relative; cursor: pointer; }
    .custom-file-upload input[type="file"] {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0; cursor: pointer; z-index: 10;
    }
    .custom-file-upload .form-control-falso { background-color: #fff; cursor: pointer; color: #6c757d; }
    .input-group-append { position: relative; z-index: 20; }
</style>

<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Escolha a imagem e ajuste a qualidade</h3>
            </div>
            <div class="card-body">
        <form action="{{ route('ferramentas.imagem.comprimir.post') }}" method="POST" enctype="multipart/form-data" id="form-img-comp">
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

            {{-- CAMPO: Input de Imagem ILUSIONISTA --}}
            <div class="form-group mb-4">
                <label for="imagem">Escolha a Imagem a Comprimir</label>
                <div class="input-group custom-file-upload">
                    <input type="file" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.webp" required>
                    <input type="text" class="form-control form-control-falso" id="input-falso-texto" readonly placeholder="Clique para selecionar uma imagem do PC...">
                    <div class="input-group-append" style="cursor: pointer;" onclick="limparArquivos()" title="Limpar">
                        <span class="input-group-text bg-white text-danger">
                            <i class="fa fa-trash"></i>
                        </span>
                    </div>
                </div>
                <small id="tamanho-info" class="text-primary font-weight-bold mt-1 d-block"></small>
            </div>

            {{-- CAMPO: Slider de Qualidade --}}
            <div class="form-group mb-4 bg-white p-4 border rounded shadow-sm">
                <label for="qualidade">Qualidade da Imagem: <span id="valor-qualidade" class="text-primary font-weight-bold">60</span>%</label>
                <input type="range" class="custom-range" id="qualidade" name="qualidade" min="1" max="100" value="60" oninput="document.getElementById('valor-qualidade').innerText = this.value">
                <div class="d-flex justify-content-between mt-2 text-muted small">
                    <span><i class="fas fa-arrow-down text-danger"></i> Menor Tamanho (Baixa Qualidade)</span>
                    <span><i class="fas fa-arrow-up text-success"></i> Maior Tamanho (Alta Qualidade)</span>
                </div>
            </div>

            {{-- BARRA DE PROGRESSO --}}
            <div id="area-progresso" class="form-group d-none mt-3">
                <label class="text-primary"><i class="fa fa-spinner fa-spin mr-1"></i> A comprimir e a processar...</label>
                <div class="progress" style="height: 20px;">
                    <div id="barra-progresso" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                        <span id="texto-progresso" class="font-weight-bold" style="font-size: 12px;">0%</span>
                    </div>
                </div>
            </div>

            <div class="form-group mt-4">
                <button type="submit" id="btn-submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-compress mr-1"></i> Comprimir e Baixar
                </button>
            </div>
        </form>
            </div>
        </div>

    </div>
</div>
@stop

@section('js')
<script>
    document.getElementById('imagem').addEventListener('change', mostrarArquivo);

    function mostrarArquivo() {
        const inputReal = document.getElementById('imagem');
        const inputFalso = document.getElementById('input-falso-texto');
        const info = document.getElementById('tamanho-info');
        
        if (!inputReal.files || inputReal.files.length === 0) {
            inputFalso.value = ''; 
            info.innerText = '';
            inputFalso.style.color = '#6c757d';
            return;
        }

        const ficheiro = inputReal.files[0];
        inputFalso.value = ficheiro.name;
        inputFalso.style.color = '#495057'; 

        const tamanhoMB = (ficheiro.size / (1024 * 1024)).toFixed(2);
        info.innerHTML = `<i class="fas fa-info-circle"></i> Tamanho original: ${tamanhoMB} MB`;
    }

    function limparArquivos() {
        document.getElementById('form-img-comp').reset();
        mostrarArquivo(); 
        document.getElementById('valor-qualidade').innerText = '60'; // Reseta o texto do slider
    }

    document.getElementById('form-img-comp').addEventListener('submit', function(e) {
        if(document.getElementById('imagem').files.length === 0) return;

        document.getElementById('btn-submit').classList.add('d-none');
        document.getElementById('area-progresso').classList.remove('d-none');

        let barra = document.getElementById('barra-progresso');
        let texto = document.getElementById('texto-progresso');
        let width = 0;

        let intervalo = setInterval(function() {
            if (width >= 90) {
                clearInterval(intervalo);
            } else {
                width += Math.floor(Math.random() * 20) + 10; 
                if(width > 90) width = 90;
                barra.style.width = width + '%';
                texto.innerText = width + '%';
            }
        }, 300);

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
            
        }, 3000);
    });
</script>
@stop