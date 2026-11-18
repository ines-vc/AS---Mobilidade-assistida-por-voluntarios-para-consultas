<?php

namespace App\Modules\Notificacoes\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Notificacoes\Services\NotificacaoService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificacaoController extends Controller
{
    public function __construct(private readonly NotificacaoService $notificacoes) {}

    /** Portal: notificações do utilizador. */
    public function index(Request $request): View
    {
        return view('portal.notificacoes.index', ['notificacoes' => $this->notificacoes->recentesPara($request->user(), 50)]);
    }

    /** GET /api/v1/notificacoes?desde={timestamp} — polling da App (ADR-006). */
    public function api(Request $request): JsonResponse
    {
        $desde = $request->query('desde') ? CarbonImmutable::parse($request->query('desde'))->utc() : null;

        return response()->json([
            'agora' => now()->toIso8601String(),
            'notificacoes' => $this->notificacoes->novasPara($request->user(), $desde)->map(fn (Notificacao $n) => [
                'id' => $n->id,
                'tipo' => $n->tipo,
                'titulo' => $n->titulo,
                'mensagem' => $n->mensagem,
                'dados' => $n->dados,
                'criada_em' => $n->created_at->toIso8601String(),
            ]),
        ]);
    }
}
