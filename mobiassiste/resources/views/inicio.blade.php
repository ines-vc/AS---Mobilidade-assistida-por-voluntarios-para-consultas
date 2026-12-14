@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <section class="relative mb-10 overflow-hidden rounded-3xl bg-teal-700 px-6 py-10 text-white shadow-lg sm:px-10">
        <div class="absolute -right-10 -top-10 h-48 w-48 rotate-[-20deg] rounded-[2.5rem] bg-mostarda-400/90" aria-hidden="true"></div>
        <div class="absolute -bottom-16 right-24 h-40 w-40 rotate-[-20deg] rounded-[2rem] bg-teal-600" aria-hidden="true"></div>
        <div class="relative max-w-xl">
            <p class="text-sm font-bold uppercase tracking-widest text-mostarda-300">Mobilidade assistida</p>
            <h1 class="mb-2 mt-2 text-4xl font-bold leading-tight">Bem-vindo ao MobiAssiste</h1>
            <p class="text-teal-100">Transporte assistido para consultas médicas, com voluntários e frotas adaptadas.</p>
        </div>
    </section>

    <div class="grid gap-6 md:grid-cols-3">
        <a href="{{ route('portal.inicio') }}" data-testid="entrar-portal"
           class="group block rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300">
            <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-700" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
            </span>
            <p class="text-sm font-semibold uppercase tracking-wide text-teal-700">Web app</p>
            <p class="mt-1 text-2xl font-bold">Portal</p>
            <p class="mt-2 text-slate-600">Técnicos sociais, operadores e gestores da IPSS.</p>
        </a>
        <a href="{{ route('voluntario.inicio') }}" data-testid="entrar-voluntario"
           class="group block rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300">
            <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-mostarda-100 text-teal-800" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14M6 17l1.5-6h9L18 17M7.5 11l1-3h7l1 3"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
            </span>
            <p class="text-sm font-semibold uppercase tracking-wide text-teal-700">App móvel</p>
            <p class="mt-1 text-2xl font-bold">Voluntário</p>
            <p class="mt-2 text-slate-600">Missões, notificações e Banco de Tempo. Instalável no telemóvel.</p>
        </a>
        <a href="{{ route('utente.inicio') }}" data-testid="entrar-utente"
           class="group block rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300">
            <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-700" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            </span>
            <p class="text-sm font-semibold uppercase tracking-wide text-teal-700">App móvel</p>
            <p class="mt-1 text-2xl font-bold">Utente e Família</p>
            <p class="mt-2 text-slate-600">Pedir e acompanhar transportes e manter o perfil de mobilidade.</p>
        </a>
    </div>
@endsection
