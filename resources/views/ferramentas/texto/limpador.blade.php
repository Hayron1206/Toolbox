@extends('layouts.toolbox')

@section('title', 'Limpar Caracteres e Extrair Números')

@section('content_header')
    <x-tool-header icon="fas fa-broom" title="Limpar Caracteres e Extrair Números" description="Remova caracteres especiais ou mantenha apenas os números do texto." />
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        @if (session('error'))
            <x-system-notification type="error" title="Não foi possível limpar o texto" :message="session('error')" />
        @endif
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Limpe e normalize o seu texto</h3>
            </div>
            <div class="card-body p-4">
            <form action="{{ route('ferramentas.texto.limpador.post') }}" method="POST">
                @csrf
                <div class="row">
                    
                    <div class="col-md-6">
                        <x-adminlte-textarea name="texto_input" label="Texto Original" rows="10" placeholder="Cole seu texto aqui..." enable-old-support>
                            {{ $textoOriginal ?? '' }}
                        </x-adminlte-textarea>
                    </div>

                    

                    <div class="col-md-6">
                        <x-adminlte-textarea name="texto_output" label="Texto Limpo" rows="10" placeholder="O resultado aparecerá aqui..." readonly>
                            {{ $textoLimpo ?? '' }}
                        </x-adminlte-textarea>

                        @if(isset($textoLimpo))
                            <x-adminlte-button id="btnCopiar" label="Copiar Resultado" theme="secondary" icon="fas fa-copy" class="float-right mt-2"/>
                        @endif
                    </div>

                    

                </div>
                <div class="col-md-12 d-flex flex-column justify-content-center align-items-center mt-3">
                    
                    {{-- O seu Custom Switch do Bootstrap --}}
                    <div class="custom-control custom-switch mb-3">
                      <input type="checkbox" class="custom-control-input" id="switchNumeros" name="apenas_numeros">
                      <label class="custom-control-label" for="switchNumeros">Apenas Números</label>
                    </div>

                    {{-- O botão de submissão --}}
                    <x-adminlte-button type="submit" label="LIMPAR >>" theme="success" icon="fas fa-magic" class="btn bg-gradient-primary px-5"/>
                    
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
        
        this.innerHTML = '<i class="fas fa-check"></i> Copiado!';
        setTimeout(() => {
            this.innerHTML = '<i class="fas fa-copy"></i> Copiar Resultado';
        }, 2000);
    });
</script>
@stop
