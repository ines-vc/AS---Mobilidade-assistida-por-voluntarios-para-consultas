@extends('layouts.app')

@section('titulo', 'Histórico e Pedidos')

@section('conteudo')
    <h1 class="mb-2 text-3xl font-bold">Histórico e Pedidos</h1>
    <p class="mb-6 text-slate-600">Utente: <strong>{{ $utente->nome }}</strong></p>

    <form method="GET" class="mb-6 flex flex-wrap items-end gap-3" data-testid="filtro-pedidos">
        <div>
            <label for="estado" class="mb-1 block font-semibold">Filtrar por estado</label>
            <select id="estado" name="estado" class="rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-filtro-estado">
                <option value="">Todos</option>
                @foreach ($estados as $e)
                    <option value="{{ $e->value }}" @selected($estado === $e)>{{ $e->value }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-lg bg-teal-700 px-4 py-3 font-semibold text-white hover:bg-teal-800" data-testid="aplicar-filtro">Filtrar</button>
    </form>

    @if ($pedidos->isEmpty())
        <p class="rounded-xl bg-white p-6 shadow" data-testid="pedidos-vazio">
            {{ $estado ? 'Não existem pedidos com o estado "'.$estado->value.'".' : 'Não existem pedidos registados' }}
        </p>
    @else
        <ul class="space-y-3" data-testid="lista-pedidos">
            @foreach ($pedidos as $pedido)
                <li data-testid="pedido-{{ $pedido->id }}">
                    <a href="{{ route('portal.pedidos.show', $pedido) }}" class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white p-5 shadow hover:shadow-lg">
                        <span>
                            <span class="block text-xl font-semibold">{{ $pedido->dataHoraLocal() }} · {{ $pedido->unidadeSaude->nome }}</span>
                            <span class="text-slate-600">Consulta nº {{ $pedido->numero_consulta }}@if ($pedido->horaRecolhaLocal()) · recolha {{ $pedido->horaRecolhaLocal() }}@endif @if ($pedido->serie_id) · {{ $pedido->rotuloPeriodicidade() }}@endif</span>
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold" data-testid="estado-{{ $pedido->id }}">{{ $pedido->estado->value }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <p class="mt-6"><a href="{{ route('portal.pedidos.create', ['utente' => $utente->id]) }}" class="rounded-lg bg-teal-700 px-4 py-3 font-semibold text-white hover:bg-teal-800">Solicitar transporte</a></p>
@endsection
