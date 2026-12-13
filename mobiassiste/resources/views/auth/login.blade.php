@extends('layouts.app')

@section('titulo', 'Entrar')

@section('conteudo')
    <div class="mx-auto max-w-md">
        <div class="mb-8 flex flex-col items-center text-center">
            @include('partials.logo-simbolo', ['classe' => 'h-20 w-20 drop-shadow-sm'])
            <p class="mt-3 text-3xl font-bold tracking-tight"><span class="text-tinta">Mobi</span><span class="text-teal-700">Assiste</span></p>
            <p class="mt-1 text-base text-slate-600">Transporte assistido para consultas médicas</p>
        </div>
        <p class="text-sm font-bold uppercase tracking-widest text-teal-700">Área reservada</p>
        <h1 class="mb-6 text-4xl font-bold">Entrar</h1>
        @include('partials.erros')
        <form method="POST" action="/login" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" data-testid="form-login">
            @csrf
            <div>
                <label for="email" class="mb-1 block font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-email">
            </div>
            <div>
                <label for="password" class="mb-1 block font-semibold">Palavra-passe</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-password">
            </div>
            <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-3.5 text-xl font-semibold text-white shadow-md hover:bg-teal-800" data-testid="entrar">Entrar <span aria-hidden="true">→</span></button>
        </form>

        @if (app()->environment('local'))
            <div class="mt-6 rounded-2xl border border-dashed border-teal-200 bg-teal-50/60 p-4 text-base text-slate-600" data-testid="contas-teste">
                <p class="font-semibold">Contas de teste (palavra-passe: <code>password</code>)</p>
                <ul class="mt-2 space-y-1">
                    <li><code>tecnico@mobiassiste.pt</code> — Técnico Social</li>
                    <li><code>operador@mobiassiste.pt</code> — Operador da IPSS</li>
                    <li><code>gestor@mobiassiste.pt</code> — Gestor da IPSS</li>
                    <li><code>voluntario@mobiassiste.pt</code> — Voluntário (3 km)</li>
                    <li><code>voluntario2@mobiassiste.pt</code> — Voluntário (12 km)</li>
                    <li><code>benedita@mobiassiste.pt</code> — Utente (Benedita Sousa)</li>
                    <li><code>familiar@mobiassiste.pt</code> — Familiar (Joana Sousa, da Benedita)</li>
                </ul>
            </div>
        @endif
    </div>
@endsection
