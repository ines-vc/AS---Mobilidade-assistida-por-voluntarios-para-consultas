@extends('layouts.voluntario')

@section('titulo', 'As minhas missões')

@section('conteudo')
    <p class="mb-4 text-slate-600">Olá, <strong>{{ $voluntario->nome }}</strong> · Banco de Tempo: <strong data-testid="saldo-banco-tempo">{{ $saldo }}</strong></p>

    <div id="erro-acao" role="alert" class="mb-4 hidden rounded-lg border border-red-300 bg-red-50 p-3 text-red-900" data-testid="erro-acao"></div>

    {{-- Missões ativas: um botão grande com a próxima etapa (RNF-03: aceitar = 1 toque) --}}
    @forelse ($missoes as $item)
        @php($m = $item['missao'])
        <article class="mb-4 rounded-xl bg-white p-5 shadow" data-testid="missao-{{ $m->id }}">
            <p class="text-sm font-semibold uppercase tracking-wide text-teal-700" data-testid="estado-missao-{{ $m->id }}">{{ $m->estado->value }}</p>
            <p class="mt-1 text-xl font-bold">{{ $m->pedido->utente->nome }}</p>
            <p class="text-slate-700">{{ $m->pedido->dataHoraLocal() }} · {{ $m->pedido->unidadeSaude->nome }}</p>
            <p class="text-slate-600">Recolha{{ $m->pedido->horaRecolhaLocal() ? ' às '.$m->pedido->horaRecolhaLocal() : '' }}: {{ $m->pedido->ponto_recolha }}</p>
            @if ($m->pedido->condicionantes)
                <p class="text-slate-600">Condicionantes: {{ $m->pedido->condicionantes }}</p>
            @endif
            @if ($m->alerta_regresso_em)
                <p class="mt-2 rounded bg-amber-50 p-2 font-semibold text-amber-900" data-testid="fim-consulta-{{ $m->id }}">A consulta terminou — pode iniciar o regresso.</p>
            @elseif ($m->estado === \App\Modules\Missoes\EstadoMissao::EmConsulta)
                <p class="mt-2 text-slate-600">Está libertado durante a consulta. Será avisado quando terminar.</p>
            @endif
            @if ($item['acao'])
                <button type="button"
                        class="mt-4 w-full rounded-xl bg-teal-700 px-4 py-4 text-xl font-semibold text-white active:bg-teal-900"
                        data-acao-url="{{ $item['acao']['url'] }}"
                        data-acao-corpo='@json($item['acao']['corpo'])'
                        data-testid="{{ $item['acao']['id'] }}-missao-{{ $m->id }}">
                    {{ $item['acao']['rotulo'] }}
                </button>
            @endif
        </article>
    @empty
        <div class="rounded-xl bg-white p-6 text-center shadow" data-testid="missoes-vazio">
            <p class="text-xl font-semibold">Sem missões atribuídas</p>
            <p class="mt-2 text-slate-600">Quando lhe for atribuída uma missão, recebe aqui uma notificação.</p>
        </div>
    @endforelse

    <h2 class="mb-3 mt-8 text-xl font-semibold">Notificações</h2>
    @forelse ($notificacoes as $n)
        <div class="mb-3 rounded-xl border-l-4 border-teal-600 bg-white p-4 shadow" data-testid="notificacao-{{ $n->tipo }}" data-notificacao-id="{{ $n->id }}">
            <p class="font-semibold">{{ $n->titulo }}</p>
            <p class="text-slate-700">{{ $n->mensagem }}</p>
            @if (! empty($n->dados['url_rota']))
                <a href="{{ $n->dados['url_rota'] }}" target="_blank" rel="noopener" class="mt-2 inline-block font-semibold text-teal-800 underline" data-testid="rota-regresso">Abrir rota de regresso</a>
            @endif
        </div>
    @empty
        <p class="text-slate-600" data-testid="notificacoes-vazio">Sem notificações.</p>
    @endforelse
@endsection

@push('scripts')
<script>
(() => {
    const token = document.querySelector('meta[name="api-token"]').content;
    const cabecalhos = { 'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}` };
    const erro = document.getElementById('erro-acao');

    // Ações da missão (UC-08) através da API /api/v1 — um toque por etapa.
    document.querySelectorAll('[data-acao-url]').forEach((botao) => {
        botao.addEventListener('click', async () => {
            botao.disabled = true;
            const corpo = JSON.parse(botao.dataset.acaoCorpo || 'null');
            const r = await fetch(botao.dataset.acaoUrl, { method: 'POST', headers: cabecalhos, body: corpo ? JSON.stringify(corpo) : null });
            if (r.ok) { location.reload(); return; }
            const dados = await r.json().catch(() => ({}));
            erro.textContent = dados.erro || dados.message || 'Não foi possível concluir a ação.';
            erro.classList.remove('hidden');
            botao.disabled = false;
        });
    });

    // Polling de notificações a cada 1 s (ADR-006, RNF-04). Recarrega só quando chega uma notificação ainda não mostrada.
    const vistas = new Set([...document.querySelectorAll('[data-notificacao-id]')].map((el) => Number(el.dataset.notificacaoId)));
    let desde = new Date().toISOString();
    setInterval(async () => {
        try {
            const r = await fetch(`/api/v1/notificacoes?desde=${encodeURIComponent(desde)}`, { headers: cabecalhos });
            if (!r.ok) return;
            const dados = await r.json();
            desde = dados.agora;
            if (dados.notificacoes.some((n) => !vistas.has(n.id))) location.reload();
        } catch (_) { /* sem rede: tenta no próximo ciclo */ }
    }, 1000);
})();
</script>
@endpush
