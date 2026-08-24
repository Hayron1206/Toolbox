@extends('adminlte::page')

@section('title', 'Redimensionar Imagem')

@section('content_header')
    <h1><i class="fas fa-compress text-primary mr-2"></i> Redimensionar Imagem</h1>
    <p class="text-muted mt-2">Altere as dimensões de uma imagem mantendo o controle sobre o tamanho final.</p>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Altere a largura e altura da sua imagem</h3>
            </div>
            
            {{-- O enctype="multipart/form-data" é OBRIGATÓRIO para enviar ficheiros! --}}
            <form action="{{ route('ferramentas.imagem.redimensionar.post') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="imagem">Escolha uma Imagem (JPG, PNG, WEBP)</label>
                        <input type="file" class="form-control-file" id="imagem" name="imagem" accept="image/*" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="largura">Nova Largura (px)</label>
                                <input type="number" class="form-control" id="largura" name="largura" placeholder="Ex: 800" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="altura">Nova Altura (px)</label>
                                <input type="number" class="form-control" id="altura" name="altura" placeholder="Ex: 600" required>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-download"></i> Redimensionar e Baixar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop