<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
    <title>@yield('titulo', 'MobiAssiste') · MobiAssiste</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-lg text-slate-900">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-30 focus:rounded-lg focus:bg-white focus:p-2">Saltar para o conteúdo</a>
    <header class="cabecalho-marca sticky top-0 z-20">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('inicio') }}" class="flex items-center gap-2 rounded-lg text-2xl font-bold tracking-tight" data-testid="logo">
                @include('partials.logo-simbolo')<span><span class="text-tinta">Mobi</span><span class="text-teal-700">Assiste</span></span>
            </a>
            @auth
                <nav class="flex flex-wrap items-center gap-1 text-base font-medium" aria-label="Navegação principal">
                    @if (request()->is('portal*'))
                        <a href="{{ route('portal.utentes.index') }}" @class(['rounded-full px-3 py-1.5 hover:bg-teal-50 hover:text-teal-700', 'bg-teal-50 text-teal-800' => request()->is('portal/utentes*')]) data-testid="nav-utentes">Utentes</a>
                        @if (auth()->user()->perfil === \App\Modules\IdentidadeAcesso\Perfil::GestorIpss)
                            <a href="{{ route('portal.matching.index') }}" @class(['rounded-full px-3 py-1.5 hover:bg-teal-50 hover:text-teal-700', 'bg-teal-50 text-teal-800' => request()->is('portal/matching*')]) data-testid="nav-matching">Matching</a>
                            <a href="{{ route('portal.frota.index') }}" @class(['rounded-full px-3 py-1.5 hover:bg-teal-50 hover:text-teal-700', 'bg-teal-50 text-teal-800' => request()->is('portal/frota*')]) data-testid="nav-frota">Frota</a>
                        @endif
                        <a href="{{ route('portal.notificacoes.index') }}" @class(['rounded-full px-3 py-1.5 hover:bg-teal-50 hover:text-teal-700', 'bg-teal-50 text-teal-800' => request()->is('portal/notificacoes*')]) data-testid="nav-notificacoes">Notificações</a>
                    @endif
                    <span class="ml-2 flex items-center gap-2 text-slate-600">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-mostarda-100 text-sm font-bold text-teal-800" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span data-testid="utilizador-atual">{{ auth()->user()->name }} · {{ auth()->user()->perfil->rotulo() }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button class="rounded-full border border-teal-700 px-4 py-1.5 text-teal-700 hover:bg-teal-700 hover:text-white" data-testid="sair">Sair</button>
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
