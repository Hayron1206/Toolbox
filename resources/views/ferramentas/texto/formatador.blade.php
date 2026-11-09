@extends('adminlte::page')

@section('title', 'Converter Maiúsculas, Minúsculas e Título')

@section('content_header')
    <x-tool-header icon="fas fa-font" title="Converter Maiúsculas, Minúsculas e Título" description="Altere a caixa do texto para letras maiúsculas, minúsculas ou formato de título." />
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('ferramentas.texto.formatador.post') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-textarea name="texto_input" label="1. Cole o Texto" rows="14" placeholder="Cole o seu texto aqui..." enable-old-support>{{ $textoOriginal ?? '' }}</x-adminlte-textarea>
                        </div>

                        <div class="col-md-6">
                            <x-adminlte-textarea name="texto_output" label="2. Resultado" rows="14" placeholder="O resultado aparecerá aqui..." readonly>{{ $textoFormatado ?? '' }}</x-adminlte-textarea>

                            @if(isset($textoFormatado))
                                <button type="button" id="btnCopiar" class="btn btn-secondary float-right mt-2"><i class="fas fa-copy"></i> Copiar Resultado</button>
                            @endif
                        </div>
                    </div>

                    <hr class="mt-4 mb-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                <label class="btn btn-outline-primary {{ (isset($acao) && $acao=='maiuscula') ? 'active' : '' }}">
                                    <input type="radio" name="acao" value="maiuscula" autocomplete="off" {{ (isset($acao) && $acao=='maiuscula') ? 'checked' : '' }}> MAIÚSCULAS
                                </label>
                                <label class="btn btn-outline-primary {{ (isset($acao) && $acao=='minuscula') ? 'active' : '' }}">
                                    <input type="radio" name="acao" value="minuscula" autocomplete="off" {{ (isset($acao) && $acao=='minuscula') ? 'checked' : '' }}> minúsculas
                                </label>
                                <label class="btn btn-outline-primary {{ (isset($acao) && $acao=='titulo') ? 'active' : '' }}">
                                    <input type="radio" name="acao" value="titulo" autocomplete="off" {{ (isset($acao) && $acao=='titulo') ? 'checked' : '' }}> Título
                                </label>
                            </div>
                        </div>

                        <x-adminlte-button type="submit" label="FORMATAR" theme="primary" icon="fas fa-filter" class="btn-lg px-5"/>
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
