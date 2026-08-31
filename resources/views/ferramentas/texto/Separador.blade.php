@extends('adminlte::page')

@section('title', 'Separador de Listas')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-layer-group mr-2 text-primary"></i> Separador de Listas em Grupos</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Divida uma lista em grupos com a quantidade de itens que escolher.</p>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        
        @if (session('error'))
            <x-adminlte-alert theme="danger" title="Atenção!">
                {{ session('error') }}
            </x-adminlte-alert>
        @endif

        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body p-4">
                
                <form action="{{ route('ferramentas.texto.separador.post') }}" method="POST">
                    @csrf
                    
                    {{-- Barra de Controle (Igual ao f_ctrl do Python) --}}
                    <div class="row bg-light p-3 rounded mb-4 border align-items-center">
                        <div class="col-md-4">
                            <x-adminlte-input name="tamanho_grupo" type="number" label="Itens por grupo:" 
                                min="1" value="{{ $tamanho_grupo ?? 300 }}" help="Número de itens em cada bloco separado."/>
                        </div>
                        
                        <div class="col-md-4 mt-2">
                            <x-adminlte-button type="submit" label="SEPARAR LISTA" theme="primary" icon="fas fa-cut" class="btn-block btn-lg"/>
                        </div>
                    </div>

                    <div class="row">
                        {{-- 1. Cole a Lista --}}
                        <div class="col-md-6">
                            <x-adminlte-textarea name="texto_input" label="1. Cole a Lista" rows="14" placeholder="Insira a sua lista aqui (um item por linha)..." enable-old-support>
                                {{ $textoOriginal ?? '' }}
                            </x-adminlte-textarea>
                        </div>

                        {{-- 2. Resultado --}}
                        <div class="col-md-6">
                            <x-adminlte-textarea name="texto_output" label="2. Resultado" rows="14" placeholder="Os grupos aparecerão aqui..." readonly>
                                {{ $textoLimpo ?? '' }}
                            </x-adminlte-textarea>

                            @if(isset($textoLimpo))
                                <button type="button" id="btnCopiar" class="btn btn-secondary float-right mt-2">
                                    <i class="fas fa-copy"></i> Copiar Resultado
                                </button>
                            @endif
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
    document.getElementById('btnCopiar')?.addEventListener('click', function() {
        let texto = document.querySelector('[name="texto_output"]');
        texto.select();
        document.execCommand('copy');
        
        let originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-check"></i> Copiado!';
        this.classList.replace('btn-secondary', 'btn-success');
        
        setTimeout(() => {
            this.innerHTML = originalText;
            this.classList.replace('btn-success', 'btn-secondary');
        }, 2000);
    });
</script>
@stop