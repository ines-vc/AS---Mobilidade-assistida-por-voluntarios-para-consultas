<?php

use App\Modules\AreaUtente\Http\Controllers\AreaUtenteController;
use App\Modules\FrotaParceiros\Http\Controllers\FrotaController;
use App\Modules\IdentidadeAcesso\Http\Controllers\LoginController;
use App\Modules\IntegracaoSaude\Http\Controllers\UnidadeSaudeController;
use App\Modules\Matching\Http\Controllers\MatchingController;
use App\Modules\Missoes\Http\Controllers\VoluntarioAppController;
use App\Modules\Notificacoes\Http\Controllers\NotificacaoController;
use App\Modules\Pedidos\Http\Controllers\PedidoController;
use App\Modules\Perfis\Http\Controllers\UtenteController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');

// Identidade e Acesso (utilizadores de teste por perfil)
Route::get('/login', [LoginController::class, 'mostrar'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'entrar'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'sair'])->middleware('auth')->name('logout');

// Web app — Portal (técnico social, operador e gestor da IPSS): renderizado no servidor (ADR-003, ADR-004).
Route::prefix('portal')->name('portal.')
    ->middleware(['auth', 'perfil:tecnico_social,operador_ipss,gestor_ipss'])
    ->group(function () {
        Route::view('/', 'portal.inicio')->name('inicio');
        Route::get('/unidades-saude', [UnidadeSaudeController::class, 'index'])->name('unidades-saude.index');
        Route::get('/notificacoes', [NotificacaoController::class, 'index'])->name('notificacoes.index');

        // UC-02 Perfil do utente
        Route::get('/utentes', [UtenteController::class, 'index'])->name('utentes.index');
        Route::get('/utentes/{utente}', [UtenteController::class, 'show'])->name('utentes.show');
        Route::get('/utentes/{utente}/perfil/editar', [UtenteController::class, 'edit'])->name('utentes.edit');
        Route::put('/utentes/{utente}/perfil', [UtenteController::class, 'update'])->name('utentes.update');

        // UC-03 Histórico e Pedidos
        Route::get('/utentes/{utente}/pedidos', [PedidoController::class, 'historico'])->name('utentes.pedidos');

        // UC-01 Solicitar transporte, UC-04 Cancelar
        Route::get('/pedidos/novo', [PedidoController::class, 'create'])->name('pedidos.create');
        Route::post('/pedidos/resumo', [PedidoController::class, 'resumo'])->name('pedidos.resumo');
        Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
        Route::post('/pedidos/{pedido}/cancelamento', [PedidoController::class, 'cancelar'])->name('pedidos.cancelar');

        // UC-05 Matching (Gestor da IPSS)
        Route::middleware('perfil:gestor_ipss')->group(function () {
            Route::get('/matching', [MatchingController::class, 'index'])->name('matching.index');
            Route::post('/matching', [MatchingController::class, 'executar'])->name('matching.executar');

            // UC-06 Frota de parceiros
            Route::get('/frota', [FrotaController::class, 'index'])->name('frota.index');
            Route::post('/frota/{viatura}/disponibilidades', [FrotaController::class, 'definirDisponibilidade'])->name('frota.disponibilidades');
            Route::post('/frota/{viatura}/bloqueios', [FrotaController::class, 'bloquear'])->name('frota.bloqueios');
        });
    });

// App móvel — Voluntário (PWA, mobile-first; ADR-004). As ações usam a API /api/v1.
Route::prefix('voluntario')->name('voluntario.')
    ->middleware(['auth', 'perfil:voluntario'])
    ->group(function () {
        Route::get('/', [VoluntarioAppController::class, 'inicio'])->name('inicio');
    });

// Área do Utente e do Familiar/Cuidador (UC-15, CR-03; ADR-004): mobile-first, acesso pela BR-09.
Route::prefix('utente')->name('utente.')
    ->middleware(['auth', 'perfil:utente,familiar'])
    ->group(function () {
        Route::get('/', [AreaUtenteController::class, 'inicio'])->name('inicio');
        Route::get('/u/{utente}', [AreaUtenteController::class, 'painel'])->name('painel');
        Route::get('/u/{utente}/pedidos/novo', [AreaUtenteController::class, 'novoPedido'])->name('pedido.novo');
        Route::post('/u/{utente}/pedidos/resumo', [AreaUtenteController::class, 'resumo'])->name('pedido.resumo');
        Route::post('/u/{utente}/pedidos', [AreaUtenteController::class, 'guardarPedido'])->name('pedido.guardar');
        Route::get('/u/{utente}/pedidos/{pedido}', [AreaUtenteController::class, 'pedido'])->name('pedido');
        Route::post('/u/{utente}/pedidos/{pedido}/cancelamento', [AreaUtenteController::class, 'cancelar'])->name('pedido.cancelar');
        Route::get('/u/{utente}/perfil', [AreaUtenteController::class, 'perfil'])->name('perfil');
        Route::put('/u/{utente}/perfil', [AreaUtenteController::class, 'guardarPerfil'])->name('perfil.guardar');
    });
