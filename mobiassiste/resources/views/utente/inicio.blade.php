@extends('layouts.utente')

@section('titulo', 'A minha área')

@section('conteudo')
    <p class="mb-6">Olá, <strong>{{ auth()->user()->name }}</strong>. Escolha a pessoa de quem quer tratar:</p>

    @forelse ($utentes as $u)
        <a href="{{ route('utente.painel', $u) }}" class="mb-4 block rounded-2xl bg-white p-6 shadow hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300" data-testid="utente-{{ $u->id }}">
            <span class="block text-2xl font-bold">{{ $u->nome }}</span>
            <span class="text-slate-600">Mobilidade {{ $u->grau_mobilidade->value }}</span>
        </a>
    @empty
        <p class="rounded-2xl bg-white p-6 shadow" data-testid="sem-utentes">Ainda não tem utentes associados. Contacte a IPSS.</p>
    @endforelse
@endsection
