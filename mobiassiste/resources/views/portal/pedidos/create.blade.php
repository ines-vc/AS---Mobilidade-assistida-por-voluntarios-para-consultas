@extends('layouts.app')

@section('titulo', 'Solicitar transporte')

@section('conteudo')
    <h1 class="mb-2 text-3xl font-bold">Solicitar transporte</h1>
    <p class="mb-6 text-slate-600">Utente: <strong>{{ $utente->nome }}</strong> · mobilidade {{ $utente->grau_mobilidade->value }}</p>
    @include('partials.erros')

    <form method="POST" action="{{ route('portal.pedidos.resumo') }}" class="space-y-5 rounded-xl bg-white p-6 shadow" data-testid="form-pedido">
        @csrf
        <input type="hidden" name="utente_id" value="{{ $utente->id }}">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="data" class="mb-1 block font-semibold">Data da consulta</label>
                <input id="data" name="data" type="date" value="{{ old('data') }}" required class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-data">
            </div>
            <div>
                <label for="hora" class="mb-1 block font-semibold">Hora</label>
                <input id="hora" name="hora" type="time" value="{{ old('hora') }}" required class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-hora">
            </div>
        </div>
        <div>
            <label for="unidade_saude_id" class="mb-1 block font-semibold">Unidade de saúde</label>
            <select id="unidade_saude_id" name="unidade_saude_id" required class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-unidade">
                @foreach ($unidades as $unidade)
                    <option value="{{ $unidade->id }}" @selected(old('unidade_saude_id') == $unidade->id)>{{ $unidade->nome }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="numero_consulta" class="mb-1 block font-semibold">Nº da consulta (atribuído pela unidade de saúde)</label>
            <input id="numero_consulta" name="numero_consulta" value="{{ old('numero_consulta') }}" required class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-numero-consulta">
        </div>
        <div>
            <label for="ponto_recolha" class="mb-1 block font-semibold">Ponto de recolha</label>
            <input id="ponto_recolha" name="ponto_recolha" value="{{ old('ponto_recolha', $utente->morada_recolha) }}" required class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-ponto-recolha">
        </div>
        <div>
            <label for="condicionantes" class="mb-1 block font-semibold">Condicionantes físicas/médicas</label>
            <input id="condicionantes" name="condicionantes" value="{{ old('condicionantes', $utente->condicionantes) }}" class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-condicionantes">
        </div>
        <button class="rounded-lg bg-teal-700 px-5 py-3 text-xl font-semibold text-white hover:bg-teal-800" data-testid="ver-resumo">Continuar para o resumo</button>
    </form>
@endsection
