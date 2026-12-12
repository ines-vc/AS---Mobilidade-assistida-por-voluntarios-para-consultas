{{-- Resumo do pedido (UC-01 passo 4), partilhado pelo Portal e pela área do utente. --}}
@php($ocorrencias = $validado['ocorrencias'])
@php($fuso = config('mobiassiste.fuso_local'))
@if (collect($ocorrencias)->contains('estado', \App\Modules\Pedidos\EstadoPedido::SobValidacao))
    <div role="alert" class="mb-6 rounded-lg border border-amber-400 bg-amber-50 p-4 text-amber-900" data-testid="alerta-antecedencia">
        A consulta é daqui a menos de 24 horas. O pedido ficará <strong>Sob Validação da IPSS</strong> e será enviado um alerta de validação urgente (BR-01).
    </div>
@endif

<dl class="grid gap-4 rounded-xl bg-white p-6 shadow sm:grid-cols-2" data-testid="resumo-pedido">
    <div><dt class="text-slate-600">Utente</dt><dd class="text-xl font-semibold">{{ $utente->nome }}</dd></div>
    <div><dt class="text-slate-600">Unidade de saúde</dt><dd class="text-xl font-semibold">{{ $unidade->nome }}</dd></div>
    <div><dt class="text-slate-600">Data e hora da consulta</dt><dd class="text-xl font-semibold">{{ \Carbon\Carbon::parse($dados['data'])->format('d/m/Y') }} às {{ $dados['hora'] }}</dd></div>
    @php($r = $validado['recolha'])
    <div><dt class="text-slate-600">Hora de recolha</dt><dd class="text-xl font-semibold"><span data-testid="resumo-hora-recolha">{{ $r['hora'] }}</span>
        <span class="block text-base font-normal text-slate-600" data-testid="resumo-origem-recolha">@switch($r['origem'])
            @case('calculada') calculada: {{ number_format($r['distancia_km'], 1, ',', '') }} km, {{ $r['viagem_minutos'] }} min de viagem + {{ config('mobiassiste.recolha_margem_minutos') }} min de margem @break
            @case('antecipada') antecipada (a calculada era {{ $r['hora_calculada'] }}) @break
            @default indicada à mão — o pedido fica sob validação da IPSS
        @endswitch</span></dd></div>
    <div><dt class="text-slate-600">Nº da consulta</dt><dd class="text-xl font-semibold">{{ $dados['numero_consulta'] }}</dd></div>
    <div><dt class="text-slate-600">Ponto de recolha</dt><dd class="text-xl font-semibold">{{ $dados['ponto_recolha'] }}</dd></div>
    <div><dt class="text-slate-600">Condicionantes</dt><dd class="text-xl font-semibold">{{ ($dados['condicionantes'] ?? '') ?: '—' }}</dd></div>
    <div><dt class="text-slate-600">Canal</dt><dd class="text-xl font-semibold">{{ ['assistido' => 'Assistido (telefone)', 'app' => 'Área do utente', 'portal' => 'Portal'][$validado['canal']] }}</dd></div>
</dl>

@if ($validado['recorrente'])
    <div class="mt-6 rounded-xl bg-white p-6 shadow" data-testid="resumo-ocorrencias">
        <h2 class="mb-3 text-xl font-semibold">Consulta recorrente — {{ config('mobiassiste.periodicidades')[$dados['periodicidade']] }} até {{ \Carbon\Carbon::parse($dados['data_fim'])->format('d/m/Y') }}</h2>
        <p class="mb-2">Serão registados <strong data-testid="total-ocorrencias">{{ count($ocorrencias) }}</strong> pedidos:</p>
        <ul class="grid gap-1 sm:grid-cols-2">
            @foreach ($ocorrencias as $o)
                <li>{{ $o['consulta']->timezone($fuso)->format('d/m/Y H:i') }} (recolha {{ $o['recolha']->timezone($fuso)->format('H:i') }})</li>
            @endforeach
        </ul>
    </div>
@endif
