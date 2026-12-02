@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1 class="mb-2 text-3xl font-bold">Bem-vindo ao MobiAssiste</h1>
    <p class="mb-8 text-slate-600">Transporte assistido para consultas médicas, com voluntários e frotas adaptadas.</p>

    <div class="grid gap-6 md:grid-cols-3">
        <a href="{{ route('portal.inicio') }}" data-testid="entrar-portal"
           class="block rounded-xl bg-white p-6 shadow transition hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300">
            <p class="text-sm font-semibold uppercase tracking-wide text-teal-700">Web app</p>
            <p class="mt-1 text-2xl font-bold">Portal</p>
            <p class="mt-2 text-slate-600">Técnicos sociais, operadores e gestores da IPSS.</p>
        </a>
        <a href="{{ route('voluntario.inicio') }}" data-testid="entrar-voluntario"
           class="block rounded-xl bg-white p-6 shadow transition hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300">
            <p class="text-sm font-semibold uppercase tracking-wide text-teal-700">App móvel</p>
            <p class="mt-1 text-2xl font-bold">Voluntário</p>
            <p class="mt-2 text-slate-600">Missões, notificações e Banco de Tempo. Instalável no telemóvel.</p>
        </a>
        <a href="{{ route('utente.inicio') }}" data-testid="entrar-utente"
           class="block rounded-xl bg-white p-6 shadow transition hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300">
            <p class="text-sm font-semibold uppercase tracking-wide text-teal-700">App móvel</p>
            <p class="mt-1 text-2xl font-bold">Utente e Família</p>
            <p class="mt-2 text-slate-600">Pedir e acompanhar transportes e manter o perfil de mobilidade.</p>
        </a>
    </div>
@endsection
