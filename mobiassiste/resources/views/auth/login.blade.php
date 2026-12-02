@extends('layouts.app')

@section('titulo', 'Entrar')

@section('conteudo')
    <div class="mx-auto max-w-md">
        <h1 class="mb-6 text-3xl font-bold">Entrar</h1>
        @include('partials.erros')
        <form method="POST" action="/login" class="space-y-5 rounded-xl bg-white p-6 shadow" data-testid="form-login">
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
            <button class="w-full rounded-lg bg-teal-700 px-4 py-3 text-xl font-semibold text-white hover:bg-teal-800" data-testid="entrar">Entrar</button>
        </form>

        @if (app()->environment('local'))
            <div class="mt-6 rounded-xl border border-dashed border-slate-300 p-4 text-base text-slate-600" data-testid="contas-teste">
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
