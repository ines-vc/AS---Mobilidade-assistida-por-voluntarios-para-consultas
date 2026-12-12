@extends('layouts.app')

@section('titulo', 'Portal')

@php
    $gestor = auth()->user()->perfil === \App\Modules\IdentidadeAcesso\Perfil::GestorIpss;
    $opcoes = array_filter([
        ['titulo' => 'Utentes', 'texto' => 'Perfis de mobilidade, histórico de pedidos e novo pedido de transporte.', 'uc' => 'UC-01 · UC-02 · UC-03 · UC-04', 'rota' => route('portal.utentes.index'), 'id' => 'utentes'],
        $gestor ? ['titulo' => 'Matching', 'texto' => 'Atribuir os pedidos pendentes a voluntários.', 'uc' => 'UC-05', 'rota' => route('portal.matching.index'), 'id' => 'matching'] : null,
        $gestor ? ['titulo' => 'Frota de parceiros', 'texto' => 'Disponibilidade das viaturas adaptadas dos parceiros.', 'uc' => 'UC-06', 'rota' => route('portal.frota.index'), 'id' => 'frota'] : null,
        ['titulo' => 'Notificações', 'texto' => 'Confirmações, alertas de validação e cancelamentos.', 'uc' => 'Notificações', 'rota' => route('portal.notificacoes.index'), 'id' => 'notificacoes'],
        ['titulo' => 'Unidades de saúde', 'texto' => 'Hospitais e centros de saúde parceiros.', 'uc' => 'Integração Saúde', 'rota' => route('portal.unidades-saude.index'), 'id' => 'unidades-saude'],
    ]);
@endphp

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Portal</h1>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-testid="menu-portal">
        @foreach ($opcoes as $opcao)
            <a href="{{ $opcao['rota'] }}" data-testid="menu-{{ $opcao['id'] }}"
               class="block rounded-xl bg-white p-5 shadow transition hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300">
                <p class="text-xl font-semibold">{{ $opcao['titulo'] }}</p>
                <p class="mt-1 text-slate-600">{{ $opcao['texto'] }}</p>
                <p class="mt-3 text-sm text-teal-700">{{ $opcao['uc'] }}</p>
            </a>
        @endforeach
    </div>
@endsection
