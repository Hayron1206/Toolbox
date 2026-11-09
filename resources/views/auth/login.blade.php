@extends('adminlte::master')

@section('title', 'Login - Caixa de Ferramentas')

@section('classes_body', 'login-page')

@section('body')
<div class="login-box">
    <div class="login-logo">
        <a href="{{ url('/') }}" style="display: flex; align-items: center; justify-content: center; gap: 15px; text-decoration: none;">
            <img src="{{ asset('vendor/adminlte/dist/img/logotoolbox.png') }}" alt="Logo" style="max-height: 60px; width: auto;">
            <span style="color: #495057; font-size: 1.8rem;"><b>TOOL</b>BOX</span>
        </a>
    </div>
    
    <div class="card card-outline card-primary" style="border-top-color: #0067c0;">
        <div class="card-body login-card-body rounded">
            <p class="login-box-msg">Faça login para iniciar</p>
            <x-validation-errors />

            <form action="{{ route('login') }}" method="post">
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

                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Senha" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                        <button type="button" class="btn btn-default" data-password-toggle aria-label="Mostrar senha" title="Mostrar senha" aria-pressed="false">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember">Lembrar de mim</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-block text-white" style="background-color: #0067c0;">Entrar</button>
                    </div>
                </div>
            </form>

            @if (Route::has('password.request'))
                <p class="mb-1 mt-3">
                    <a href="{{ route('password.request') }}" style="color: #0067c0;">Esqueci minha senha</a>
                </p>
            @endif
            
            @if (Route::has('register'))
                <p class="mb-0">
                    <a href="{{ route('register') }}" class="text-center" style="color: #0067c0;">Cadastrar novo usuário</a>
                </p>
            @endif
        </div>
    </div>
</div>
@stop

@section('adminlte_js')
    @include('auth.partials.password-visibility')
@stop
