@extends('adminlte::page')

@section('title', 'Comparador de Listas')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-not-equal mr-2 text-primary"></i> Comparador de Listas</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Compare duas listas e identifique itens exclusivos ou compartilhados.</p>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body p-4">
                
                <form action="{{ route('ferramentas.texto.comparador.post') }}" method="POST">
                    @csrf
                    
                    {{-- Opções de Comparação --}}
                    <div class="row bg-light p-3 rounded mb-4 border align-items-center">
                        <div class="col-md-8">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="switchCaixa" name="ignorar_caixa" checked>
                                <label class="custom-control-label" for="switchCaixa">Ignorar Maiúsculas/Minúsculas nas comparações (Ex: "Email" = "email")</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <x-adminlte-button type="submit" label="COMPARAR LISTAS" theme="primary" icon="fas fa-balance-scale" class="btn-block btn-lg"/>
                        </div>
                    </div>

                    {{-- Caixas de Entrada --}}
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-textarea name="lista_a" label="Lista A" rows="10" placeholder="Cole aqui a primeira lista..." enable-old-support>
                                {{ $lista_a ?? '' }}
                            </x-adminlte-textarea>
                        </div>
                        <div class="col-md-6">
                            <x-adminlte-textarea name="lista_b" label="Lista B" rows="10" placeholder="Cole aqui a segunda lista..." enable-old-support>
                                {{ $lista_b ?? '' }}
                            </x-adminlte-textarea>
                        </div>
                    </div>

                </form>

                <hr class="mt-4 mb-4">

                {{-- Resultados da Comparação (Visível apenas após processar) --}}
                @if(isset($apenasA))
                    <h5 class="text-primary mb-3"><i class="fas fa-poll-h mr-2"></i> Resultados da Comparação</h5>
                    
                    {{-- Navegação das Tabs --}}
                    <ul class="nav nav-tabs" id="resultadosTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold text-primary" id="tab-apenas-a" data-toggle="tab" href="#content-apenas-a" role="tab">
                                Apenas na Lista A <span class="badge badge-primary ml-1">{{ $contagem['a'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold text-danger" id="tab-apenas-b" data-toggle="tab" href="#content-apenas-b" role="tab">
                                Apenas na Lista B <span class="badge badge-danger ml-1">{{ $contagem['b'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold text-success" id="tab-ambas" data-toggle="tab" href="#content-ambas" role="tab">
                                Em Ambas (Interseção) <span class="badge badge-success ml-1">{{ $contagem['ambas'] }}</span>
                            </a>
                        </li>
                    </ul>

                    {{-- Conteúdo das Tabs --}}
                    <div class="tab-content border border-top-0 p-3 bg-white" id="resultadosTabContent">
                        
                        {{-- Tab: Apenas na Lista A --}}
                        <div class="tab-pane fade show active" id="content-apenas-a" role="tabpanel">
                            <x-adminlte-textarea name="result_a" rows="8" readonly>
                                {{ $apenasA }}
                            </x-adminlte-textarea>
                            <button type="button" class="btn btn-sm btn-outline-primary btn-copiar" data-target="result_a">
                                <i class="fas fa-copy"></i> Copiar Resultados de A
                            </button>
                        </div>

                        {{-- Tab: Apenas na Lista B --}}
                        <div class="tab-pane fade" id="content-apenas-b" role="tabpanel">
                            <x-adminlte-textarea name="result_b" rows="8" readonly>
                                {{ $apenasB }}
                            </x-adminlte-textarea>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-copiar" data-target="result_b">
                                <i class="fas fa-copy"></i> Copiar Resultados de B
                            </button>
                        </div>

                        {{-- Tab: Em Ambas --}}
                        <div class="tab-pane fade" id="content-ambas" role="tabpanel">
                            <x-adminlte-textarea name="result_ambas" rows="8" readonly>
                                {{ $emAmbas }}
                            </x-adminlte-textarea>
                            <button type="button" class="btn btn-sm btn-outline-success btn-copiar" data-target="result_ambas">
                                <i class="fas fa-copy"></i> Copiar Interseção
                            </button>
                        </div>

                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    // Lógica para os múltiplos botões de copiar
    document.querySelectorAll('.btn-copiar').forEach(button => {
        button.addEventListener('click', function() {
            let targetName = this.getAttribute('data-target');
            let textArea = document.querySelector(`[name="${targetName}"]`);
            
            textArea.select();
            document.execCommand('copy');
            
            let originalText = this.innerHTML;
            let originalClass = this.className;
            
            this.innerHTML = '<i class="fas fa-check"></i> Copiado!';
            this.className = 'btn btn-sm btn-success btn-copiar';
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.className = originalClass;
            }, 2000);
        });
    });
</script>
@stop