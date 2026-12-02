@extends('layouts.app')

@section('titulo', 'Resumo do pedido')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Resumo do pedido</h1>
    @include('pedidos._resumo')

    <form method="POST" action="{{ route('portal.pedidos.store') }}" class="mt-6 flex flex-wrap gap-3">
        @csrf
        @foreach ($dados as $campo => $valor)
            <input type="hidden" name="{{ $campo }}" value="{{ $valor }}">
        @endforeach
        <button class="rounded-lg bg-teal-700 px-5 py-3 text-xl font-semibold text-white hover:bg-teal-800" data-testid="confirmar-pedido">Confirmar pedido</button>
        <a href="{{ route('portal.pedidos.create', ['utente' => $utente->id]) }}" class="rounded-lg border border-slate-400 px-5 py-3 text-xl hover:bg-slate-100">Voltar</a>
    </form>
@endsection
