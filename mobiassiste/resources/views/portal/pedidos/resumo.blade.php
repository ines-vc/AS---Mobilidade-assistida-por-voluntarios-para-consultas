@extends('layouts.app')

@section('titulo', 'Resumo do pedido')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Resumo do pedido</h1>

    @if ($validado['estado'] === \App\Modules\Pedidos\EstadoPedido::SobValidacao)
        <div role="alert" class="mb-6 rounded-lg border border-amber-400 bg-amber-50 p-4 text-amber-900" data-testid="alerta-antecedencia">
            A consulta é daqui a menos de 24 horas. O pedido ficará <strong>Sob Validação da IPSS</strong> e será enviado um alerta de validação urgente (BR-01).
        </div>
    @endif

    <dl class="grid gap-4 rounded-xl bg-white p-6 shadow sm:grid-cols-2" data-testid="resumo-pedido">
        <div><dt class="text-slate-600">Utente</dt><dd class="text-xl font-semibold">{{ $utente->nome }}</dd></div>
        <div><dt class="text-slate-600">Unidade de saúde</dt><dd class="text-xl font-semibold">{{ $unidade->nome }}</dd></div>
        <div><dt class="text-slate-600">Data e hora</dt><dd class="text-xl font-semibold">{{ \Carbon\Carbon::parse($dados['data'])->format('d/m/Y') }} às {{ $dados['hora'] }}</dd></div>
        <div><dt class="text-slate-600">Nº da consulta</dt><dd class="text-xl font-semibold">{{ $dados['numero_consulta'] }}</dd></div>
        <div><dt class="text-slate-600">Ponto de recolha</dt><dd class="text-xl font-semibold">{{ $dados['ponto_recolha'] }}</dd></div>
        <div><dt class="text-slate-600">Condicionantes</dt><dd class="text-xl font-semibold">{{ $dados['condicionantes'] ?: '—' }}</dd></div>
        <div><dt class="text-slate-600">Canal</dt><dd class="text-xl font-semibold">{{ $validado['canal'] === 'assistido' ? 'Assistido (telefone)' : 'Portal' }}</dd></div>
    </dl>

    <form method="POST" action="{{ route('portal.pedidos.store') }}" class="mt-6 flex flex-wrap gap-3">
        @csrf
        @foreach ($dados as $campo => $valor)
            <input type="hidden" name="{{ $campo }}" value="{{ $valor }}">
        @endforeach
        <button class="rounded-lg bg-teal-700 px-5 py-3 text-xl font-semibold text-white hover:bg-teal-800" data-testid="confirmar-pedido">Confirmar pedido</button>
        <a href="{{ route('portal.pedidos.create', ['utente' => $utente->id]) }}" class="rounded-lg border border-slate-400 px-5 py-3 text-xl hover:bg-slate-100">Voltar</a>
    </form>
@endsection
