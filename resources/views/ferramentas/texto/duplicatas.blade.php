@extends('adminlte::page')

@section('title', 'Remover Duplicatas')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-copy mr-2 text-primary"></i> Remover Linhas Duplicadas</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Remova itens repetidos de uma lista preservando o conteúdo útil.</p>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body p-4">
                
                @if(isset($totalRemovidas))
                    <div class="alert {{ $totalRemovidas > 0 ? 'alert-success' : 'alert-info' }} alert-dismissible fade show" role="alert">
                        @if($totalRemovidas > 0)
                            <i class="fas fa-check-circle mr-2"></i> <strong>Sucesso!</strong> Foram encontradas e removidas <strong>{{ $totalRemovidas }}</strong> linhas duplicadas.
                        @else
                            <i class="fas fa-info-circle mr-2"></i> Nenhuma linha duplicada foi encontrada no seu texto.
                        @endif
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <form action="{{ route('ferramentas.texto.duplicatas.post') }}" method="POST">
                    @csrf
                    <div class="row">
                        
                        {{-- Caixa da Esquerda: Entrada --}}
                        <div class="col-md-6">
                            <x-adminlte-textarea name="texto_input" label="Texto Original (Uma linha por item)" rows="12" placeholder="Cole a sua lista aqui..." enable-old-support>
                                {{ $textoOriginal ?? '' }}
                            </x-adminlte-textarea>
                        </div>

                        {{-- Caixa da Direita: Saída --}}
                        <div class="col-md-6">
                            <x-adminlte-textarea name="texto_output" label="Lista sem Duplicatas" rows="12" placeholder="O resultado aparecerá aqui..." readonly>
                                {{ $textoLimpo ?? '' }}
                            </x-adminlte-textarea>

                            @if(isset($textoLimpo))
                                <button type="button" id="btnCopiar" class="btn btn-secondary float-right mt-2">
                                    <i class="fas fa-copy"></i> Copiar Resultado
                                </button>
                            @endif
                        </div>
                    </div>

                    <hr class="mt-4 mb-4">

                    {{-- Opções e Botão de Ação --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" id="switchCaixa" name="ignorar_caixa" checked>
                                <label class="custom-control-label" for="switchCaixa">Ignorar Maiúsculas/Minúsculas (Ex: "Email" = "email")</label>
                            </div>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="switchBranco" name="remover_em_branco" checked>
                                <label class="custom-control-label" for="switchBranco">Remover linhas em branco</label>
                            </div>
                        </div>

                        <x-adminlte-button type="submit" label="REMOVER DUPLICATAS" theme="primary" icon="fas fa-filter" class="btn-lg px-5"/>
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