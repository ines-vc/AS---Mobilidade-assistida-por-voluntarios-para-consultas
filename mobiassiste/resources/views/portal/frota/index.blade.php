@extends('layouts.app')

@section('titulo', 'Frota de parceiros')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Frota de parceiros</h1>
    @include('partials.erros')

    @forelse ($viaturas as $v)
        <section class="mb-6 rounded-xl bg-white p-6 shadow" data-testid="viatura-{{ $v->matricula }}">
            <h2 class="text-xl font-semibold">{{ $v->descricao }} {{ $v->matricula }}</h2>
            <p class="text-slate-600">{{ $v->parceiro }}</p>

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
        </section>
    @empty
        <p data-testid="frota-vazia">Não existem viaturas de parceiros registadas.</p>
    @endforelse
@endsection
