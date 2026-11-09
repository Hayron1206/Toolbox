@extends('layouts.toolbox')

@section('title', 'Formatar Texto e Espaçamento')

@section('content_header')
    <x-tool-header icon="fas fa-font" title="Formatar Texto e Espaçamento" description="Altere a caixa das letras e limpe espaços ou linhas vazias." />
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('ferramentas.texto.formatador.post') }}" method="POST">
                    @csrf
                    <x-validation-errors />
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

                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-select name="acao" label="Formato das letras">
                                <option value="maiuscula" @selected(old('acao', $acao ?? 'maiuscula') === 'maiuscula')>MAIÚSCULAS</option>
                                <option value="minuscula" @selected(old('acao', $acao ?? '') === 'minuscula')>minúsculas</option>
                                <option value="titulo" @selected(old('acao', $acao ?? '') === 'titulo')>Formato de Título</option>
                                <option value="frase" @selected(old('acao', $acao ?? '') === 'frase')>Início de frase</option>
                            </x-adminlte-select>
                        </div>

                        @php($opcoesAtuais = old('opcoes', $opcoesSelecionadas ?? []))
                        <div class="col-md-6">
                            <label>Limpeza de espaços e linhas</label>
                            <div class="custom-control custom-checkbox mb-2">
                                <input class="custom-control-input" type="checkbox" id="opcao-aparar-linhas" name="opcoes[]" value="aparar_linhas" @checked(in_array('aparar_linhas', $opcoesAtuais, true))>
                                <label class="custom-control-label" for="opcao-aparar-linhas">Remover espaços no início e no fim de cada linha</label>
                            </div>
                            <div class="custom-control custom-checkbox mb-2">
                                <input class="custom-control-input" type="checkbox" id="opcao-reduzir-espacos" name="opcoes[]" value="reduzir_espacos" @checked(in_array('reduzir_espacos', $opcoesAtuais, true))>
                                <label class="custom-control-label" for="opcao-reduzir-espacos">Substituir espaços e tabulações repetidos por um espaço</label>
                            </div>
                            <div class="custom-control custom-checkbox mb-2">
                                <input class="custom-control-input" type="checkbox" id="opcao-remover-linhas-vazias" name="opcoes[]" value="remover_linhas_vazias" @checked(in_array('remover_linhas_vazias', $opcoesAtuais, true))>
                                <label class="custom-control-label" for="opcao-remover-linhas-vazias">Remover linhas vazias</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        <x-adminlte-button type="submit" label="FORMATAR TEXTO" theme="primary" icon="fas fa-magic" class="btn-lg px-5" />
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
