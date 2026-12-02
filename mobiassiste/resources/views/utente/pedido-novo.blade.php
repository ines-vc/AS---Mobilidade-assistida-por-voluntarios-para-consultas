@extends('layouts.utente')

@section('titulo', 'Pedir transporte')

@section('conteudo')
    <p class="mb-6">Para: <strong>{{ $utente->nome }}</strong></p>
    <form method="POST" action="{{ route('utente.pedido.resumo', $utente) }}" class="space-y-5 rounded-2xl bg-white p-5 shadow" data-testid="form-pedido">
        @csrf
        @include('pedidos._campos')
        <button class="w-full rounded-2xl bg-teal-700 px-5 py-4 text-2xl font-bold text-white hover:bg-teal-800" data-testid="ver-resumo">Continuar</button>
    </form>
@endsection
