<?php

namespace App\Modules\Missoes\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\BancoTempo\Services\BancoTempoService;
use App\Modules\Missoes\Services\MissaoService;
use App\Modules\Notificacoes\Services\NotificacaoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** App do Voluntário (PWA, ADR-004): ecrã inicial com missões, notificações e saldo. */
class VoluntarioAppController extends Controller
{
    public function __construct(
        private readonly MissaoService $missoes,
        private readonly NotificacaoService $notificacoes,
        private readonly BancoTempoService $bancoTempo,
    ) {}

    public function inicio(Request $request): View
    {
        $user = $request->user();
        $voluntario = $user->voluntario;
        abort_unless($voluntario, 403);

        // Token Sanctum usado pelo JavaScript da App para chamar a API /api/v1 (ADR-003).
        if (! $request->session()->has('api_token')) {
            $request->session()->put('api_token', $user->createToken('app-voluntario')->plainTextToken);
        }

        return view('voluntario.inicio', [
            'voluntario' => $voluntario,
            'missoes' => $this->missoes->ativasDe($voluntario)
                ->map(fn ($m) => ['missao' => $m, 'acao' => $this->missoes->proximaAcao($m)]),
            'notificacoes' => $this->notificacoes->recentesPara($user, 5),
            'saldo' => BancoTempoService::formatar($this->bancoTempo->saldoMinutos($voluntario)),
            'apiToken' => $request->session()->get('api_token'),
        ]);
    }
}
