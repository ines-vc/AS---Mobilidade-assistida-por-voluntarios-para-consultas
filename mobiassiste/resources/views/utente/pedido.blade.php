@extends('layouts.utente')

@section('titulo', 'Pedido #'.$pedido->id)

@section('conteudo')
    @if (session('confirmacao'))
        <div role="status" class="mb-6 rounded-xl border border-green-300 bg-green-50 p-4 text-green-900" data-testid="confirmacao-pedido">
            Pedido registado com sucesso. Estado: <strong>{{ $pedido->estado->value }}</strong>.
            @if ($pedido->serie_id) Foram registados {{ $pedido->totalSerie() }} pedidos ({{ strtolower($pedido->rotuloPeriodicidade()) }}).@endif
        </div>
    @endif

    <dl class="space-y-4 rounded-2xl bg-white p-6 shadow" data-testid="detalhe-pedido">
        <div><dt class="text-slate-600">Estado</dt><dd class="text-2xl font-bold" data-testid="estado-pedido">{{ $pedido->estado->value }}</dd></div>
        <div><dt class="text-slate-600">Consulta</dt><dd class="font-semibold">{{ $pedido->dataHoraLocal() }} · {{ $pedido->unidadeSaude->nome }}</dd></div>
        <div><dt class="text-slate-600">Hora de recolha</dt><dd class="font-semibold" data-testid="hora-recolha-pedido">{{ $pedido->horaRecolhaLocal() ?? '—' }}</dd></div>
        <div><dt class="text-slate-600">Voluntário</dt><dd class="font-semibold" data-testid="voluntario-pedido">{{ $pedido->missao && $pedido->missao->estado !== \App\Modules\Missoes\EstadoMissao::Cancelada ? $pedido->missao->voluntario->nome : 'Ainda não atribuído' }}</dd></div>
        @if ($pedido->serie_id)
            <div><dt class="text-slate-600">Consulta recorrente</dt><dd class="font-semibold">{{ $pedido->rotuloPeriodicidade() }} até {{ $pedido->serie_fim->format('d/m/Y') }}</dd></div>
        @endif
        <div><dt class="text-slate-600">Pedido feito por</dt><dd class="font-semibold" data-testid="autor-pedido">{{ $pedido->autor->name }}</dd></div>
    </dl>

    @if ($pedido->estado->cancelavel())
        <form method="POST" action="{{ route('utente.pedido.cancelar', [$utente, $pedido]) }}" class="mt-6 space-y-3 rounded-2xl bg-white p-6 shadow">
            @csrf
            <label for="motivo" class="block font-semibold">Motivo (opcional)</label>
            <input id="motivo" name="motivo" class="w-full rounded-xl border border-slate-400 px-3 py-3" data-testid="campo-motivo">
            <button class="w-full rounded-2xl bg-red-700 px-5 py-4 text-xl font-bold text-white hover:bg-red-800" data-testid="cancelar-pedido">Cancelar este pedido</button>
        </form>
    @endif

    <a href="{{ route('utente.painel', $utente) }}" class="mt-6 block text-center text-teal-800 underline">Voltar aos pedidos</a>
@endsection
