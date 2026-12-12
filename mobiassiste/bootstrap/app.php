<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Apoio aos testes de ponta a ponta (ADR-002): só existe no ambiente e2e, nunca em produção.
            if (app()->environment('e2e')) {
                \Illuminate\Support\Facades\Route::middleware('api')->prefix('_e2e')->group(base_path('routes/e2e.php'));
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Confiar no proxy/túnel HTTPS (ex.: cloudflared, load balancer) para gerar URLs https:// corretos.
        $middleware->trustProxies(at: '*');

        // Autorização por perfil de ator (ADR-007)
        $middleware->alias(['perfil' => \App\Modules\IdentidadeAcesso\Http\Middleware\ExigirPerfil::class]);
    })
    ->withCommands([
        \App\Modules\IntegracaoSaude\Console\SimularFimConsulta::class,
        \App\Modules\Matching\Console\AtribuirPedido::class,
        \App\Modules\Matching\Console\ExperienciaConcorrencia::class,
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
