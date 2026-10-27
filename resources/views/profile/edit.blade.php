@extends('adminlte::page')

@section('title', 'Meu Perfil')

@section('content_header')
    <h1><i class="fas fa-user-circle mr-2"></i>Meu Perfil</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Dados da conta</h3>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                        @endif

                        <x-validation-errors />

                        <div class="form-group">
                            <label for="name">Nome</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                maxlength="255"
                                required
                                autocomplete="name"
                            >
                            @error('name')
                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                maxlength="255"
                                required
                                autocomplete="email"
                            >
                            @error('email')
                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr>
                        <h5>Alterar senha</h5>
                        <p class="text-muted">Deixe os campos de senha vazios se não quiser alterá-la.</p>

                        <div class="form-group">
                            <label for="current_password">Senha atual</label>
                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                autocomplete="current-password"
                            >
                            @error('current_password')
                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Nova senha</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                autocomplete="new-password"
                            >
                            @error('password')
                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="password_confirmation">Confirmar nova senha</label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="form-control"
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>Salvar alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile text-center">
                    <img
                        class="profile-user-img img-fluid img-circle"
                        src="{{ Auth::user()->adminlte_image() }}"
                        alt="Foto padrão do usuário"
                    >
                    <h3 class="profile-username mt-3">{{ $user->name }}</h3>
                    <p class="text-muted">{{ $user->email }}</p>
                    <p class="text-muted small mb-0">Foto padrão da conta</p>
                </div>
            </div>
        </div>
    </div>
@stop
