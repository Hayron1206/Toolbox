@extends('adminlte::master')

@section('title', 'Recuperar Senha - Caixa de Ferramentas')

@section('classes_body', 'login-page')

@section('body')
<div class="login-box">
    {{-- O nosso cabeçalho com Flexbox --}}
    <div class="login-logo">
        <a href="{{ url('/') }}" style="display: flex; align-items: center; justify-content: center; gap: 15px; text-decoration: none;">
            <img src="{{ asset('vendor/adminlte/dist/img/logotoolbox.png') }}" alt="Logo" style="max-height: 60px; width: auto;">
            <span style="color: #495057; font-size: 1.8rem;"><b>Caixa de</b> Ferramentas</span>
        </a>
    </div>

    <div class="card card-outline card-primary" style="border-top-color: #0067c0;">
        <div class="card-body login-card-body rounded">
            <p class="login-box-msg">Esqueceu sua senha? Informe seu e-mail para receber um link de recuperação.</p>

            {{-- Mensagem de sucesso quando o email é enviado --}}
            @if (session('status'))
                <div class="alert alert-success" role="alert" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724;">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="post">
                @csrf

                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="E-mail" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-block text-white" style="background-color: #0067c0;">
                            Enviar Link de Recuperação
                        </button>
                    </div>
                </div>
            </form>

            <p class="mt-3 mb-1 text-center">
                <a href="{{ route('login') }}" style="color: #0067c0;">Voltar para o Login</a>
            </p>
        </div>
    </div>
</div>
@stop