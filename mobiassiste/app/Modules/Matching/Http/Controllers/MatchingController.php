<?php

namespace App\Modules\Matching\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Matching\Services\MatchingService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** UC-05: acionamento do motor de matching pelo Gestor da IPSS (web) ou por API. */
class MatchingController extends Controller
{
    public function __construct(private readonly MatchingService $matching) {}

    public function index(): View
    {
        return view('portal.matching.index', [
            'pendentes' => PedidoTransporte::with('utente', 'unidadeSaude')
                ->where('estado', EstadoPedido::PendenteTriagem)->orderBy('data_hora_consulta')->get(),
            'resultados' => session('resultados'),
        ]);
    }

    public function executar(): RedirectResponse
    {
        return redirect()->route('portal.matching.index')->with('resultados', $this->matching->executar());
    }

    /** POST /api/v1/matching/execucoes */
    public function executarApi(): JsonResponse
    {
        return response()->json(['atribuicoes' => $this->matching->executar()]);
    }
}
