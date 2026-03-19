@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><i class="fas fa-home text-primary"></i> Bem-vindo à Toolbox</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <p class="mb-0">Olá, <b>{{ Auth::user()->name }}</b>! Escolha uma ferramenta no menu lateral para começar.</p>
                </div>
            </div>
        </div>
    </div>
@stop