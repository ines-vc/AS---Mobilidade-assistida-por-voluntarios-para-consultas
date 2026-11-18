@extends('layouts.app')

@section('titulo', 'Notificações')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Notificações</h1>
    @if ($notificacoes->isEmpty())
        <p data-testid="notificacoes-vazio">Sem notificações.</p>
    @else
        <ul class="space-y-3" data-testid="lista-notificacoes">
            @foreach ($notificacoes as $n)
                <li class="rounded-xl bg-white p-5 shadow" data-testid="notificacao-{{ $n->tipo }}">
                    <p class="font-semibold">{{ $n->titulo }}</p>
                    <p class="text-slate-700">{{ $n->mensagem }}</p>
                    <p class="text-sm text-slate-500">{{ $n->created_at->timezone(config('mobiassiste.fuso_local'))->format('d/m/Y H:i') }}</p>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
