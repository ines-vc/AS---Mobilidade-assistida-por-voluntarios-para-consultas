@extends('layouts.app')

@section('titulo', 'Frota de parceiros')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Frota de parceiros</h1>
    @include('partials.erros')

    <form method="GET" class="mb-6 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow" data-testid="form-verificar">
        <div>
            <label for="verificar_data" class="mb-1 block font-semibold">Verificar disponibilidade em</label>
            <input id="verificar_data" name="verificar_data" type="date" value="{{ request('verificar_data') }}" class="rounded-lg border border-slate-400 px-3 py-2" data-testid="verificar-data">
        </div>
        <div>
            <label for="verificar_hora" class="mb-1 block font-semibold">às</label>
            <input id="verificar_hora" name="verificar_hora" type="time" value="{{ request('verificar_hora') }}" class="rounded-lg border border-slate-400 px-3 py-2" data-testid="verificar-hora">
        </div>
        <button class="rounded-lg border border-teal-700 px-4 py-2 font-semibold text-teal-800 hover:bg-teal-50" data-testid="verificar">Verificar</button>
    </form>

    @forelse ($viaturas as $v)
        <section class="mb-6 rounded-xl bg-white p-6 shadow" data-testid="viatura-{{ $v->matricula }}">
            <h2 class="text-xl font-semibold">{{ $v->descricao }} {{ $v->matricula }}</h2>
            <p class="text-slate-600">{{ $v->parceiro }}</p>
            @if ($verificacao)
                <p class="mt-2 font-semibold" data-testid="verificacao-{{ $v->matricula }}">{{ $verificacao[$v->id] }}</p>
            @endif

            <h3 class="mt-4 font-semibold">Calendário</h3>
            @if ($v->periodos->isEmpty())
                <p class="text-slate-600" data-testid="calendario-vazio-{{ $v->matricula }}">Sem períodos definidos.</p>
            @else
                <ul class="mt-2 space-y-1" data-testid="calendario-{{ $v->matricula }}">
                    @foreach ($v->periodos as $p)
                        <li data-testid="periodo-{{ $p->id }}">
                            <span class="font-semibold">{{ $p->rotulo() }}</span> —
                            {{ $p->tipo === \App\Modules\FrotaParceiros\Models\PeriodoViatura::MANUTENCAO ? 'Em manutenção' : 'Disponível' }}
                        </li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('portal.frota.disponibilidades', $v) }}" class="mt-4 grid gap-3 sm:grid-cols-4 sm:items-end" data-testid="form-disponibilidade-{{ $v->matricula }}">
                @csrf
                <div>
                    <label for="data-{{ $v->id }}" class="mb-1 block font-semibold">Dia</label>
                    <input id="data-{{ $v->id }}" name="data" type="date" required class="w-full rounded-lg border border-slate-400 px-3 py-2" data-testid="disp-data">
                </div>
                <div>
                    <label for="inicio-{{ $v->id }}" class="mb-1 block font-semibold">Das</label>
                    <input id="inicio-{{ $v->id }}" name="hora_inicio" type="time" required class="w-full rounded-lg border border-slate-400 px-3 py-2" data-testid="disp-inicio">
                </div>
                <div>
                    <label for="fim-{{ $v->id }}" class="mb-1 block font-semibold">Às</label>
                    <input id="fim-{{ $v->id }}" name="hora_fim" type="time" required class="w-full rounded-lg border border-slate-400 px-3 py-2" data-testid="disp-fim">
                </div>
                <button class="rounded-lg bg-teal-700 px-4 py-2 font-semibold text-white hover:bg-teal-800" data-testid="definir-disponibilidade">Definir disponibilidade</button>
            </form>

            <form method="POST" action="{{ route('portal.frota.bloqueios', $v) }}" class="mt-4 grid gap-3 sm:grid-cols-4 sm:items-end" data-testid="form-bloqueio-{{ $v->matricula }}">
                @csrf
                <div>
                    <label for="bloq-data-{{ $v->id }}" class="mb-1 block font-semibold">Manutenção no dia</label>
                    <input id="bloq-data-{{ $v->id }}" name="data" type="date" required class="w-full rounded-lg border border-slate-400 px-3 py-2" data-testid="bloq-data">
                </div>
                <div class="sm:col-span-2">
                    <label for="bloq-motivo-{{ $v->id }}" class="mb-1 block font-semibold">Motivo</label>
                    <input id="bloq-motivo-{{ $v->id }}" name="motivo" class="w-full rounded-lg border border-slate-400 px-3 py-2" placeholder="ex.: revisão anual" data-testid="bloq-motivo">
                </div>
                <button class="rounded-lg bg-amber-700 px-4 py-2 font-semibold text-white hover:bg-amber-800" data-testid="bloquear-manutencao">Bloquear para manutenção</button>
            </form>
        </section>
    @empty
        <p data-testid="frota-vazia">Não existem viaturas de parceiros registadas.</p>
    @endforelse
@endsection
