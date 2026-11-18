@extends('layouts.app')

@section('titulo', 'Unidades de saúde')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Unidades de saúde</h1>

    @if ($unidades->isEmpty())
        <p data-testid="unidades-vazio">Não existem unidades de saúde registadas.</p>
    @else
        <ul class="space-y-3" data-testid="lista-unidades">
            @foreach ($unidades as $unidade)
                <li class="rounded-lg bg-white p-4 shadow" data-testid="unidade-{{ $unidade->id }}">
                    <p class="font-semibold">{{ $unidade->nome }}</p>
                    <p class="text-slate-600">{{ $unidade->morada }}</p>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
