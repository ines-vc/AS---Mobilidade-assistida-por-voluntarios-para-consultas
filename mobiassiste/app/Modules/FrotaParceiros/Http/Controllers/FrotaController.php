<?php

namespace App\Modules\FrotaParceiros\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\FrotaParceiros\Models\ViaturaAdaptada;
use App\Modules\FrotaParceiros\Services\FrotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** UC-06: catálogo e calendário da frota de parceiros (Gestor da IPSS). */
class FrotaController extends Controller
{
    public function __construct(private readonly FrotaService $frota) {}

    public function index(Request $request): View
    {
        $viaturas = $this->frota->catalogo();

        // Verificação da disponibilidade num dia e hora (UC-06.S2)
        $verificacao = null;
        if ($request->filled(['verificar_data', 'verificar_hora'])) {
            $momento = \Carbon\CarbonImmutable::createFromFormat('Y-m-d H:i',
                $request->query('verificar_data').' '.$request->query('verificar_hora'), config('mobiassiste.fuso_local'))->utc();
            $verificacao = $viaturas->mapWithKeys(fn ($v) => [$v->id => $this->frota->estado($v, $momento)]);
        }

        return view('portal.frota.index', ['viaturas' => $viaturas, 'verificacao' => $verificacao]);
    }

    /** UC-06.S1 */
    public function definirDisponibilidade(Request $request, ViaturaAdaptada $viatura): RedirectResponse
    {
        $periodo = $this->frota->definirDisponibilidade($viatura, $request->only('data', 'hora_inicio', 'hora_fim'));

        return redirect()->route('portal.frota.index')
            ->with('sucesso', "Disponibilidade registada: {$viatura->matricula}, {$periodo->rotulo()}.");
    }

    /** UC-06.S2 A1 */
    public function bloquear(Request $request, ViaturaAdaptada $viatura): RedirectResponse
    {
        $periodo = $this->frota->bloquearManutencao($viatura, $request->only('data', 'hora_inicio', 'hora_fim', 'motivo'));

        return redirect()->route('portal.frota.index')
            ->with('sucesso', "Viatura {$viatura->matricula} bloqueada para manutenção: {$periodo->rotulo()}.");
    }
}
