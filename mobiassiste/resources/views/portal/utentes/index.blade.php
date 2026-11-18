@extends('layouts.app')

@section('titulo', 'Utentes')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Utentes</h1>

    @if ($utentes->isEmpty())
        <p data-testid="utentes-vazio">Não existem utentes associados.</p>
    @else
        <ul class="space-y-4" data-testid="lista-utentes">
            @foreach ($utentes as $utente)
                <li class="rounded-xl bg-white p-5 shadow" data-testid="utente-{{ $utente->id }}">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xl font-semibold">{{ $utente->nome }}</p>
                            <p class="text-slate-600">Mobilidade {{ $utente->grau_mobilidade->value }} · {{ $utente->ipss?->nome ?? 'Sem IPSS' }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2 text-base">
                            <a href="{{ route('portal.utentes.show', $utente) }}" class="rounded-lg border border-teal-700 px-3 py-2 text-teal-800 hover:bg-teal-50" data-testid="ver-perfil-{{ $utente->id }}">Perfil</a>
                            <a href="{{ route('portal.utentes.pedidos', $utente) }}" class="rounded-lg border border-teal-700 px-3 py-2 text-teal-800 hover:bg-teal-50" data-testid="historico-{{ $utente->id }}">Histórico e Pedidos</a>
                            <a href="{{ route('portal.pedidos.create', ['utente' => $utente->id]) }}" class="rounded-lg bg-teal-700 px-3 py-2 font-semibold text-white hover:bg-teal-800" data-testid="solicitar-transporte-{{ $utente->id }}">Solicitar transporte</a>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
