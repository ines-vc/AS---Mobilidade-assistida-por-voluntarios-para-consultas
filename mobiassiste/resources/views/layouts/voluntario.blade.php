<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="api-token" content="{{ $apiToken ?? '' }}">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>@yield('titulo', 'Voluntário') · MobiAssiste</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-lg text-slate-900">
    <div class="mx-auto flex min-h-screen max-w-md flex-col bg-slate-50">
        <header class="cabecalho-marca sticky top-0 z-10 flex items-center justify-between gap-3 px-4 py-3">
            <div class="flex min-w-0 items-center gap-2">
                @include('partials.logo-simbolo', ['classe' => 'h-8 w-8'])
                <p class="truncate text-xl font-bold tracking-tight text-tinta" data-testid="titulo-app">@yield('titulo', 'MobiAssiste')</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-full border border-teal-700 px-4 py-1.5 text-base font-medium text-teal-700 hover:bg-teal-700 hover:text-white" data-testid="sair">Sair</button>
            </form>
        </header>

        <main class="flex-1 px-4 py-6">
            @yield('conteudo')
        </main>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
        }
    </script>
    @stack('scripts')
</body>
</html>
