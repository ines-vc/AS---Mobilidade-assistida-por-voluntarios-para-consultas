<?php

namespace App\Modules\Pedidos\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\IntegracaoSaude\Services\UnidadeSaudeService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Pedidos\Services\PedidoService;
use App\Modules\Perfis\Models\Utente;
use App\Modules\Perfis\Services\PerfilUtenteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** UC-01 Solicitar, UC-03 Consultar e UC-04 Cancelar (Portal Web). */
class PedidoController extends Controller
{
    public const CAMPOS = ['utente_id', 'unidade_saude_id', 'data', 'hora', 'hora_recolha', 'numero_consulta', 'ponto_recolha', 'condicionantes', 'recorrente', 'periodicidade', 'data_fim'];

    public function __construct(
        private readonly PedidoService $pedidos,
        private readonly PerfilUtenteService $perfis,
        private readonly UnidadeSaudeService $unidades,
    ) {}

    /** UC-01 passos 1 e 2 */
    public function create(Request $request): View
    {
        $utente = Utente::findOrFail($request->query('utente'));
        abort_unless($this->perfis->podeVer($request->user(), $utente), 403);

        return view('portal.pedidos.create', [
            'utente' => $utente,
            'unidades' => $this->unidades->listar(),
        ]);
    }

    /** UC-01 passos 3 e 4: valida e mostra o resumo */
    public function resumo(Request $request): View
    {
        $this->autorizarUtente($request);
        $dados = $this->pedidos->validar($request->only(self::CAMPOS), $request->user());

        return view('portal.pedidos.resumo', [
            'dados' => $request->only(self::CAMPOS),
            'validado' => $dados,
            'utente' => Utente::find($dados['utente_id']),
            'unidade' => \App\Modules\IntegracaoSaude\Models\UnidadeSaude::find($dados['unidade_saude_id']),
        ]);
    }

    /** UC-01 passos 5 e 6 */
    public function store(Request $request): RedirectResponse
    {
        $this->autorizarUtente($request);
        $pedido = $this->pedidos->submeter($request->only(self::CAMPOS), $request->user());

        return redirect()->route('portal.pedidos.show', $pedido)->with('confirmacao', true);
    }

    /** UC-01 confirmação e UC-03 detalhe */
    public function show(Request $request, PedidoTransporte $pedido): View
    {
        abort_unless($this->perfis->podeVer($request->user(), $pedido->utente), 403);

        return view('portal.pedidos.show', ['pedido' => $pedido->load('utente', 'unidadeSaude', 'autor', 'missao.voluntario', 'missao.viatura', 'servicoRecurso')]);
    }

    /** UC-03 Histórico e Pedidos (A1 filtro por estado) */
    public function historico(Request $request, Utente $utente): View
    {
        abort_unless($this->perfis->podeVer($request->user(), $utente), 403);
        $estado = EstadoPedido::tryFrom((string) $request->query('estado'));

        return view('portal.pedidos.historico', [
            'utente' => $utente,
            'pedidos' => $this->pedidos->historico($utente, $estado),
            'estado' => $estado,
            'estados' => EstadoPedido::cases(),
        ]);
    }

    /** UC-04 */
    public function cancelar(Request $request, PedidoTransporte $pedido): RedirectResponse
    {
        abort_unless($this->perfis->podeVer($request->user(), $pedido->utente), 403);
        $v = $request->validate(['motivo' => ['nullable', 'string', 'max:255'], 'ambito' => ['nullable', 'in:esta,seguintes']]);

        if (($v['ambito'] ?? 'esta') === 'seguintes') { // UC-04 (CR-01): esta e as seguintes da série
            $n = $this->pedidos->cancelarSerie($pedido, $request->user(), $v['motivo'] ?? null);

            return redirect()->route('portal.pedidos.show', $pedido)->with('sucesso', "Cancelados {$n} pedidos da série (este e os seguintes).");
        }

        $pedido = $this->pedidos->cancelar($pedido, $request->user(), $v['motivo'] ?? null);

        return redirect()->route('portal.pedidos.show', $pedido)->with('sucesso', $pedido->cancelamento_tardio
            ? 'Pedido cancelado (cancelamento tardio). O voluntário e o Gestor da IPSS foram notificados.'
            : 'Pedido cancelado.');
    }

    private function autorizarUtente(Request $request): void
    {
        $utente = Utente::find($request->input('utente_id'));
        abort_if($utente && ! $this->perfis->podeVer($request->user(), $utente), 403);
    }
}
