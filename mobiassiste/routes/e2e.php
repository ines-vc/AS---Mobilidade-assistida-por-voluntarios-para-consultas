<?php

use Database\Seeders\E2E\CenariosE2E;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
| Apoio aos testes Playwright (ADR-002). Carregado apenas com APP_ENV=e2e (bootstrap/app.php):
| repõe a BD e prepara o cenário de um caso de teste antes de cada teste.
| Não faz parte do contrato da API (E5 3.1).
*/
Route::post('/cenario/{nome}', function (Request $request, string $nome) {
    Artisan::call('migrate:fresh', ['--force' => true, '--seed' => true]);

    return response()->json(app(CenariosE2E::class)->preparar($nome));
})->where('nome', '[a-z0-9-]+');
