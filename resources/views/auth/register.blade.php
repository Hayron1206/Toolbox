@extends('adminlte::master')

@section('title', 'Cadastrar - Caixa de Ferramentas')

@section('classes_body', 'register-page')

@section('body')
<div class="register-box">
    {{-- O seu logo alinhado com Flexbox --}}
    <div class="register-logo">
        <a href="{{ url('/') }}" style="display: flex; align-items: center; justify-content: center; gap: 15px; text-decoration: none;">
            <img src="{{ asset('vendor/adminlte/dist/img/logotoolbox.png') }}" alt="Logo" style="max-height: 60px; width: auto;">
            <span style="color: #495057; font-size: 1.8rem;"><b>Caixa de</b> Ferramentas</span>
        </a>
    </div>

    <div class="card card-outline card-primary" style="border-top-color: #0067c0;">
        <div class="card-body register-card-body rounded">
            <p class="login-box-msg">Cadastrar um novo usuário</p>
            <x-validation-errors />

            <form action="{{ route('register') }}" method="post">
                @csrf

                <div class="input-group mb-3">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nome completo" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-user"></span></div>
                    </div>
                    @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="E-mail" required>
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

                <div class="input-group mb-3">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar senha" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                        <button type="button" class="btn btn-default" data-password-toggle aria-label="Mostrar senha" title="Mostrar senha" aria-pressed="false">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-block text-white" style="background-color: #0067c0;">Cadastrar</button>
                    </div>
                </div>
            </form>

            <p class="mb-0 mt-3 text-center">
                <a href="{{ route('login') }}" class="text-center" style="color: #0067c0;">Já tenho uma conta</a>
            </p>
        </div>
    </div>
</div>
@stop

@section('adminlte_js')
    @include('auth.partials.password-visibility')
@stop
