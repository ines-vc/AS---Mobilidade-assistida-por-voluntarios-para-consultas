@extends('layouts.app')

@section('titulo', 'Solicitar transporte')

@section('conteudo')
    <h1 class="mb-2 text-3xl font-bold">Solicitar transporte</h1>
    <p class="mb-6 text-slate-600">Utente: <strong>{{ $utente->nome }}</strong> · mobilidade {{ $utente->grau_mobilidade->value }}</p>
    @include('partials.erros')

    <form method="POST" action="{{ route('portal.pedidos.resumo') }}" class="space-y-5 rounded-xl bg-white p-6 shadow" data-testid="form-pedido">
        @csrf
        <input type="hidden" name="utente_id" value="{{ $utente->id }}">
        @include('pedidos._campos')
        <button class="rounded-lg bg-teal-700 px-5 py-3 text-xl font-semibold text-white hover:bg-teal-800" data-testid="ver-resumo">Continuar para o resumo</button>
    </form>
@endsection
