@extends('layouts.utente')

@section('titulo', 'Confirmar pedido')

@section('conteudo')
    @include('pedidos._resumo')
    <form method="POST" action="{{ route('utente.pedido.guardar', $utente) }}" class="mt-6 grid gap-3">
        @csrf
        @foreach ($dados as $campo => $valor)
            <input type="hidden" name="{{ $campo }}" value="{{ $valor }}">
        @endforeach
        <button class="rounded-2xl bg-teal-700 px-5 py-4 text-2xl font-bold text-white hover:bg-teal-800" data-testid="confirmar-pedido">Confirmar pedido</button>
        <a href="{{ route('utente.pedido.novo', $utente) }}" class="rounded-2xl border-2 border-slate-400 px-5 py-4 text-center text-xl">Voltar</a>
    </form>
@endsection
