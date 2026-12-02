@extends('layouts.utente')

@section('titulo', $utente->nome)

@section('conteudo')
    <div class="mb-8 grid gap-4">
        <a href="{{ route('utente.pedido.novo', $utente) }}" class="block rounded-2xl bg-teal-700 px-6 py-5 text-center text-2xl font-bold text-white hover:bg-teal-800" data-testid="pedir-transporte">Pedir transporte</a>
        <a href="{{ route('utente.perfil', $utente) }}" class="block rounded-2xl border-2 border-teal-700 px-6 py-4 text-center text-xl font-semibold text-teal-800 hover:bg-teal-50" data-testid="abrir-perfil">Perfil de mobilidade</a>
    </div>

    <h2 class="mb-4 text-2xl font-bold">Pedidos</h2>
    @if ($pedidos->isEmpty())
        <p class="rounded-2xl bg-white p-6 shadow" data-testid="pedidos-vazio">Não existem pedidos registados</p>
    @else
        <ul class="space-y-4" data-testid="lista-pedidos">
            @foreach ($pedidos as $p)
                <li data-testid="pedido-{{ $p->id }}">
                    <a href="{{ route('utente.pedido', [$utente, $p]) }}" class="block rounded-2xl bg-white p-5 shadow hover:shadow-lg">
                        <span class="block text-xl font-bold">{{ $p->dataHoraLocal() }}</span>
                        <span class="block text-slate-700">{{ $p->unidadeSaude->nome }}@if ($p->horaRecolhaLocal()) · recolha {{ $p->horaRecolhaLocal() }}@endif</span>
                        <span class="mt-2 inline-block rounded-full bg-slate-100 px-3 py-1 font-semibold" data-testid="estado-{{ $p->id }}">{{ $p->estado->value }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
