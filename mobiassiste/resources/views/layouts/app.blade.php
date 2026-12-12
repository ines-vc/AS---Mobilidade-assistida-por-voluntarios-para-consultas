<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
    <title>@yield('titulo', 'MobiAssiste') · MobiAssiste</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-lg text-slate-900">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:bg-white focus:p-2">Saltar para o conteúdo</a>
    <header class="bg-teal-800 text-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="{{ route('inicio') }}" class="text-2xl font-semibold" data-testid="logo">MobiAssiste</a>
            @auth
                <nav class="flex flex-wrap items-center gap-4 text-base" aria-label="Navegação principal">
                    @if (request()->is('portal*'))
                        <a href="{{ route('portal.utentes.index') }}" class="underline-offset-4 hover:underline" data-testid="nav-utentes">Utentes</a>
                        @if (auth()->user()->perfil === \App\Modules\IdentidadeAcesso\Perfil::GestorIpss)
                            <a href="{{ route('portal.matching.index') }}" class="underline-offset-4 hover:underline" data-testid="nav-matching">Matching</a>
                            <a href="{{ route('portal.frota.index') }}" class="underline-offset-4 hover:underline" data-testid="nav-frota">Frota</a>
                        @endif
                        <a href="{{ route('portal.notificacoes.index') }}" class="underline-offset-4 hover:underline" data-testid="nav-notificacoes">Notificações</a>
                    @endif
                    <span class="text-teal-100" data-testid="utilizador-atual">{{ auth()->user()->name }} · {{ auth()->user()->perfil->rotulo() }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded bg-teal-900 px-3 py-1 hover:bg-teal-950" data-testid="sair">Sair</button>
                    </form>
                </nav>
            @endauth
        </div>
    </header>
    <main id="conteudo" class="mx-auto max-w-5xl px-4 py-8">
        @if (session('sucesso'))
            <div role="status" class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-900" data-testid="mensagem-sucesso">{{ session('sucesso') }}</div>
        @endif
        @yield('conteudo')
    </main>
</body>
</html>
