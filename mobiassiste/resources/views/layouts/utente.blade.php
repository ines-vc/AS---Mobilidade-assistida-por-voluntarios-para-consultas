<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f766e">
    <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>@yield('titulo', 'A minha área') · MobiAssiste</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Área do utente e do familiar (UC-15): letra grande, botões grandes, um passo por ecrã (RNF-03, WCAG 2.1 AA). --}}
<body class="min-h-screen bg-slate-50 text-xl text-slate-900">
    <div class="mx-auto flex min-h-screen max-w-xl flex-col">
        <header class="sticky top-0 z-10 flex items-center justify-between gap-3 bg-teal-700 px-4 py-4 text-white">
            <a href="{{ route('utente.inicio') }}" class="text-2xl font-semibold" data-testid="titulo-area">@yield('titulo', 'A minha área')</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-lg bg-teal-800 px-4 py-2 text-lg" data-testid="sair">Sair</button>
            </form>
        </header>
        <main class="flex-1 px-4 py-6">
            @if (session('sucesso'))
                <div role="status" class="mb-6 rounded-xl border border-green-300 bg-green-50 p-4 text-green-900" data-testid="mensagem-sucesso">{{ session('sucesso') }}</div>
            @endif
            @include('partials.erros')
            @yield('conteudo')
        </main>
    </div>
</body>
</html>
