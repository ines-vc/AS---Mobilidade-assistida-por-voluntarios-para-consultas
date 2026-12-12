@extends('layouts.app')

@section('titulo', 'Pedido #'.$pedido->id)

@section('conteudo')
    @if (session('confirmacao'))
        <div role="status" class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-900" data-testid="confirmacao-pedido">
            Pedido registado com sucesso. Estado: <strong>{{ $pedido->estado->value }}</strong>.
        </div>
        @if ($pedido->estado === \App\Modules\Pedidos\EstadoPedido::SobValidacao)
            <div role="alert" class="mb-6 rounded-lg border border-amber-400 bg-amber-50 p-4 text-amber-900" data-testid="alerta-validacao-urgente">
                Validação manual urgente: o Gestor da IPSS foi alertado porque a consulta é daqui a menos de 24 horas.
            </div>
        @endif
    @endif

    <h1 class="mb-6 text-3xl font-bold">Pedido #{{ $pedido->id }}</h1>

    <dl class="grid gap-4 rounded-xl bg-white p-6 shadow sm:grid-cols-2" data-testid="detalhe-pedido">
        <div><dt class="text-slate-600">Estado</dt><dd class="text-xl font-semibold" data-testid="estado-pedido">{{ $pedido->estado->value }}@if ($pedido->cancelamento_tardio) <span class="ml-2 rounded bg-red-100 px-2 py-0.5 text-base text-red-800" data-testid="cancelamento-tardio">cancelamento tardio</span>@endif</dd></div>
        <div><dt class="text-slate-600">Utente</dt><dd class="text-xl font-semibold">{{ $pedido->utente->nome }}</dd></div>
        <div><dt class="text-slate-600">Horário</dt><dd class="text-xl font-semibold" data-testid="horario-pedido">{{ $pedido->dataHoraLocal() }}</dd></div>
        <div><dt class="text-slate-600">Hora de recolha</dt><dd class="text-xl font-semibold"><span data-testid="hora-recolha-pedido">{{ $pedido->horaRecolhaLocal() ?? '—' }}</span>@if ($pedido->rotuloOrigemRecolha())<span class="block text-base font-normal text-slate-600" data-testid="origem-recolha">{{ $pedido->rotuloOrigemRecolha() }}</span>@endif</dd></div>
        @if ($pedido->motivo_validacao)
            <div><dt class="text-slate-600">Motivo da validação</dt><dd class="text-xl font-semibold" data-testid="motivo-validacao">{{ $pedido->motivo_validacao }}</dd></div>
        @endif
        @if ($pedido->servicoRecurso)
            <div><dt class="text-slate-600">Serviço do operador de recurso</dt><dd class="text-xl font-semibold" data-testid="servico-recurso">{{ $pedido->servicoRecurso->referencia }} · tarifa {{ number_format($pedido->servicoRecurso->tarifa_eur, 2, ',', ' ') }} €</dd></div>
        @endif
        @if ($pedido->serie_id)
            <div><dt class="text-slate-600">Consulta recorrente</dt><dd class="text-xl font-semibold" data-testid="serie-pedido">{{ $pedido->rotuloPeriodicidade() }} até {{ $pedido->serie_fim->format('d/m/Y') }} ({{ $pedido->totalSerie() }} pedidos)</dd></div>
        @endif
        <div><dt class="text-slate-600">Unidade de saúde</dt><dd class="text-xl font-semibold">{{ $pedido->unidadeSaude->nome }} · consulta nº {{ $pedido->numero_consulta }}</dd></div>
        <div><dt class="text-slate-600">Voluntário / viatura</dt><dd class="text-xl font-semibold" data-testid="voluntario-pedido">{{ $pedido->recursoAtribuido() }}</dd></div>
        <div><dt class="text-slate-600">Ponto de recolha</dt><dd class="text-xl font-semibold">{{ $pedido->ponto_recolha }}</dd></div>
        <div><dt class="text-slate-600">Canal</dt><dd class="text-xl font-semibold" data-testid="canal-pedido">{{ ['assistido' => 'Assistido (telefone)', 'app' => 'Área do utente', 'portal' => 'Portal'][$pedido->canal] ?? $pedido->canal }}</dd></div>
        <div><dt class="text-slate-600">Registado por</dt><dd class="text-xl font-semibold" data-testid="autor-pedido">{{ $pedido->autor->name }} ({{ $pedido->autor->perfil->rotulo() }})</dd></div>
        @if ($pedido->motivo_cancelamento)
            <div><dt class="text-slate-600">Motivo do cancelamento</dt><dd class="text-xl font-semibold">{{ $pedido->motivo_cancelamento }}</dd></div>
        @endif
    </dl>

    @include('partials.erros')

    @if ($pedido->estado->cancelavel())
        <form method="POST" action="{{ route('portal.pedidos.cancelar', $pedido) }}" class="mt-6 space-y-3 rounded-xl bg-white p-6 shadow" data-testid="form-cancelar">
            @csrf
            <label for="motivo" class="block font-semibold">Motivo do cancelamento</label>
            <input id="motivo" name="motivo" class="w-full rounded-lg border border-slate-400 px-3 py-3" placeholder="ex.: consulta desmarcada" data-testid="campo-motivo">
            @if ($pedido->serie_id)
                <fieldset class="flex flex-wrap gap-6" data-testid="ambito-cancelamento">
                    <legend class="mb-1 font-semibold">Consulta recorrente: cancelar</legend>
                    <label class="flex items-center gap-2"><input type="radio" name="ambito" value="esta" checked class="h-5 w-5" data-testid="ambito-esta"> Só esta</label>
                    <label class="flex items-center gap-2"><input type="radio" name="ambito" value="seguintes" class="h-5 w-5" data-testid="ambito-seguintes"> Esta e as seguintes</label>
                </fieldset>
            @endif
            <button class="rounded-lg bg-red-700 px-5 py-3 text-xl font-semibold text-white hover:bg-red-800" data-testid="cancelar-pedido">Cancelar pedido</button>
        </form>
    @endif

    <p class="mt-6"><a href="{{ route('portal.utentes.pedidos', $pedido->utente) }}" class="text-teal-800 underline">Ver histórico de {{ $pedido->utente->nome }}</a></p>
@endsection
