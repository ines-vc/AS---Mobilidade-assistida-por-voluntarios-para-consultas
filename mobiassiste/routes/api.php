<?php

use App\Modules\IntegracaoSaude\Http\Controllers\HospitalWebhookController;
use App\Modules\Matching\Http\Controllers\MatchingController;
use App\Modules\Missoes\Http\Controllers\MissaoApiController;
use App\Modules\Notificacoes\Http\Controllers\NotificacaoController;
use Illuminate\Support\Facades\Route;

/*
| API REST /api/v1 (ADR-003). Contrato: docs/design/E5-Desenho.md, secção 3.1.
| Não criar endpoints fora do contrato.
*/
Route::prefix('v1')->name('api.v1.')->group(function () {
    // B2B — Sistema Hospitalar (autenticação HMAC no serviço; UC-11)
    Route::post('/b2b/hospital/eventos', HospitalWebhookController::class)->name('b2b.hospital.eventos');

    Route::middleware('auth:sanctum')->group(function () {
        // App do Voluntário (UC-08, UC-11)
        Route::middleware('perfil:voluntario')->group(function () {
            Route::get('/missoes', [MissaoApiController::class, 'index'])->name('missoes.index');
            Route::post('/missoes/{missao}/aceitacao', [MissaoApiController::class, 'aceitar'])->name('missoes.aceitacao');
            Route::post('/missoes/{missao}/checkins', [MissaoApiController::class, 'checkin'])->name('missoes.checkins');
            Route::post('/missoes/{missao}/conclusao', [MissaoApiController::class, 'concluir'])->name('missoes.conclusao');
        });

        Route::get('/notificacoes', [NotificacaoController::class, 'api'])->name('notificacoes.index');

        // UC-05 (Gestor da IPSS)
        Route::post('/matching/execucoes', [MatchingController::class, 'executarApi'])
            ->middleware('perfil:gestor_ipss')->name('matching.execucoes');
    });
});
