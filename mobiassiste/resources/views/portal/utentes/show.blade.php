@extends('layouts.app')

@section('titulo', 'Perfil de '.$utente->nome)

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">{{ $utente->nome }}</h1>

    <dl class="grid gap-4 rounded-xl bg-white p-6 shadow sm:grid-cols-2" data-testid="perfil-utente">
        <div><dt class="text-slate-600">Grau de mobilidade</dt><dd class="text-xl font-semibold" data-testid="perfil-grau">{{ $utente->grau_mobilidade->rotulo() }}</dd></div>
        <div><dt class="text-slate-600">Condicionantes</dt><dd class="text-xl font-semibold" data-testid="perfil-condicionantes">{{ $utente->condicionantes ?: '—' }}</dd></div>
        <div><dt class="text-slate-600">Morada de recolha</dt><dd class="text-xl font-semibold" data-testid="perfil-morada">{{ $utente->morada_recolha }}</dd></div>
        <div><dt class="text-slate-600">IPSS</dt><dd class="text-xl font-semibold">{{ $utente->ipss?->nome ?? '—' }}</dd></div>
    </dl>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('portal.utentes.edit', $utente) }}" class="rounded-lg bg-teal-700 px-4 py-3 font-semibold text-white hover:bg-teal-800" data-testid="editar-perfil">Editar perfil</a>
        <a href="{{ route('portal.utentes.pedidos', $utente) }}" class="rounded-lg border border-teal-700 px-4 py-3 text-teal-800 hover:bg-teal-50">Histórico e Pedidos</a>
    </div>
@endsection
