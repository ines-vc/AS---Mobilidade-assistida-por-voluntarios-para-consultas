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

    public function index(): View
    {
        return view('portal.frota.index', ['viaturas' => $this->frota->catalogo()]);
    }

    /** UC-06.S1 */
    public function definirDisponibilidade(Request $request, ViaturaAdaptada $viatura): RedirectResponse
    {
        $periodo = $this->frota->definirDisponibilidade($viatura, $request->only('data', 'hora_inicio', 'hora_fim'));

        return redirect()->route('portal.frota.index')
            ->with('sucesso', "Disponibilidade registada: {$viatura->matricula}, {$periodo->rotulo()}.");
    }
}
