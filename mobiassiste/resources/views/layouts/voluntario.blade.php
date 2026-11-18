<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f766e">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="api-token" content="{{ $apiToken ?? '' }}">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>@yield('titulo', 'Voluntário') · MobiAssiste</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-lg text-slate-900">
    <div class="mx-auto flex min-h-screen max-w-md flex-col bg-slate-50">
        <header class="sticky top-0 z-10 flex items-center justify-between bg-teal-700 px-4 py-4 text-white">
            <p class="text-xl font-semibold" data-testid="titulo-app">@yield('titulo', 'MobiAssiste')</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded bg-teal-800 px-3 py-1 text-base" data-testid="sair">Sair</button>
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
