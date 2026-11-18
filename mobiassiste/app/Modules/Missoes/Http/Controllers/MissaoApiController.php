<?php

namespace App\Modules\Missoes\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Services\MissaoService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** API da App do Voluntário — UC-08 (E5 3.1). */
class MissaoApiController extends Controller
{
    public function __construct(private readonly MissaoService $missoes) {}

    /** GET /api/v1/missoes?voluntario=me */
    public function index(Request $request): JsonResponse
    {
        $voluntario = $request->user()->voluntario;
        abort_unless($voluntario, 403);

        return response()->json(['missoes' => $this->missoes->ativasDe($voluntario)->map(fn (Missao $m) => $this->json($m))]);
    }

    /** POST /api/v1/missoes/{id}/aceitacao */
    public function aceitar(Request $request, Missao $missao): JsonResponse
    {
        return $this->executar($request, $missao, fn () => $this->missoes->aceitar($missao));
    }

    /** POST /api/v1/missoes/{id}/checkins {etapa} */
    public function checkin(Request $request, Missao $missao): JsonResponse
    {
        $etapa = $request->validate(['etapa' => ['required', 'in:recolha,chegada,regresso']])['etapa'];

        return $this->executar($request, $missao, fn () => $this->missoes->checkin($missao, $etapa));
    }

    /** POST /api/v1/missoes/{id}/conclusao */
    public function concluir(Request $request, Missao $missao): JsonResponse
    {
        return $this->executar($request, $missao, fn () => $this->missoes->concluir($missao));
    }

    private function executar(Request $request, Missao $missao, callable $acao): JsonResponse
    {
        abort_unless($request->user()->voluntario?->id === $missao->voluntario_id, 403);

        try {
            return response()->json(['missao' => $this->json($acao())]);
        } catch (DomainException $e) {
            return response()->json(['erro' => $e->getMessage()], 422);
        }
    }

    private function json(Missao $m): array
    {
        return [
            'id' => $m->id,
            'estado' => $m->estado->value,
            'pedido_id' => $m->pedido_id,
            'utente' => $m->pedido?->utente?->nome,
            'consulta' => $m->pedido?->data_hora_consulta?->toIso8601String(),
            'unidade_saude' => $m->pedido?->unidadeSaude?->nome,
        ];
    }
}
