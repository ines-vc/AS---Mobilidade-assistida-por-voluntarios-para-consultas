@extends('layouts.app')

@section('titulo', 'Matching')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Matching de pedidos</h1>

    @if ($resultados)
        <div class="mb-6 rounded-xl bg-white p-6 shadow" data-testid="resultados-matching">
            <h2 class="mb-3 text-xl font-semibold">Resultado da última execução</h2>
            @if (empty($resultados))
                <p>Não havia pedidos "Pendente de Triagem".</p>
            @else
                <ul class="space-y-2">
                    @foreach ($resultados as $r)
                        <li data-testid="resultado-{{ $r['pedido_id'] }}">
                            Pedido #{{ $r['pedido_id'] }} ({{ $r['utente'] }}):
                            @if ($r['atribuido'])
                                <strong class="text-green-800">{{ ($r['tipo_recurso'] ?? null) === 'operador' ? 'reencaminhado para' : 'atribuído a' }} {{ $r['recurso'] }}</strong>@if ($r['distancia_km'] !== null) — {{ number_format($r['distancia_km'], 1, ',', '') }} km @endif
                            @else
                                <strong class="text-amber-800">não atribuído</strong> — {{ $r['motivo'] }}
                            @endif
                            <span class="text-slate-500">({{ $r['duracao_ms'] }} ms)</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <div class="rounded-xl bg-white p-6 shadow">
        <h2 class="mb-3 text-xl font-semibold">Pedidos "Pendente de Triagem" ({{ $pendentes->count() }})</h2>
        @if ($pendentes->isEmpty())
            <p data-testid="pendentes-vazio">Não há pedidos pendentes.</p>
        @else
            <ul class="mb-4 space-y-1" data-testid="lista-pendentes">
                @foreach ($pendentes as $p)
                    <li>#{{ $p->id }} · {{ $p->utente->nome }} · {{ $p->dataHoraLocal() }} · {{ $p->unidadeSaude->nome }} · mobilidade {{ $p->utente->grau_mobilidade->value }}</li>
                @endforeach
            </ul>
        @endif
        <form method="POST" action="{{ route('portal.matching.executar') }}">
            @csrf
            <button class="rounded-lg bg-teal-700 px-5 py-3 text-xl font-semibold text-white hover:bg-teal-800" data-testid="executar-matching">Executar matching</button>
        </form>
    </div>
@endsection
