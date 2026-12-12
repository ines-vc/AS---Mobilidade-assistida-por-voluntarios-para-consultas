<?php

namespace App\Modules\AreaUtente\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\IntegracaoSaude\Services\UnidadeSaudeService;
use App\Modules\Pedidos\Http\Controllers\PedidoController;
use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Pedidos\Services\PedidoService;
use App\Modules\Perfis\GrauMobilidade;
use App\Modules\Perfis\Models\Utente;
use App\Modules\Perfis\Services\PerfilUtenteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC-15 Área do Utente e do Familiar (CR-03). Vistas mobile-first próprias; os serviços e as
 * validações são os mesmos do Portal (UC-01 a UC-04). Acesso pela BR-09 (PerfilUtenteService::podeVer).
 */
class AreaUtenteController extends Controller
{
    public function __construct(
        private readonly PerfilUtenteService $perfis,
        private readonly PedidoService $pedidos,
        private readonly UnidadeSaudeService $unidades,
    ) {}

    /** Familiar → utentes a cargo; utente → a sua página. */
    public function inicio(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->perfil === Perfil::Utente) {
            abort_unless($user->utente_id, 403);

            return redirect()->route('utente.painel', $user->utente_id);
        }

        return view('utente.inicio', ['utentes' => $this->perfis->utentesVisiveisPara($user)]);
    }

    /** Pedidos do utente e ações principais (UC-03). */
    public function painel(Request $request, Utente $utente): View
    {
        $this->autorizar($request, $utente);

        return view('utente.painel', ['utente' => $utente, 'pedidos' => $this->pedidos->historico($utente)]);
    }

    /** UC-01 passos 1 e 2 */
    public function novoPedido(Request $request, Utente $utente): View
    {
        $this->autorizar($request, $utente);

        return view('utente.pedido-novo', ['utente' => $utente, 'unidades' => $this->unidades->listar()]);
    }

    /** UC-01 passos 3 e 4 */
    public function resumo(Request $request, Utente $utente): View
    {
        $this->autorizar($request, $utente);
        $dados = $this->dados($request, $utente);

        return view('utente.pedido-resumo', [
            'utente' => $utente,
            'dados' => $dados,
            'validado' => $this->pedidos->validar($dados, $request->user()),
            'unidade' => UnidadeSaude::find($dados['unidade_saude_id']),
        ]);
    }

    /** UC-01 passos 5 e 6 */
    public function guardarPedido(Request $request, Utente $utente): RedirectResponse
    {
        $this->autorizar($request, $utente);
        $pedido = $this->pedidos->submeter($this->dados($request, $utente), $request->user());

        return redirect()->route('utente.pedido', [$utente, $pedido])->with('confirmacao', true);
    }

    public function pedido(Request $request, Utente $utente, PedidoTransporte $pedido): View
    {
        $this->autorizarPedido($request, $utente, $pedido);

        return view('utente.pedido', ['utente' => $utente, 'pedido' => $pedido->load('unidadeSaude', 'missao.voluntario', 'missao.viatura', 'servicoRecurso', 'autor')]);
    }

    /** UC-04 */
    public function cancelar(Request $request, Utente $utente, PedidoTransporte $pedido): RedirectResponse
    {
        $this->autorizarPedido($request, $utente, $pedido);
        $v = $request->validate(['motivo' => ['nullable', 'string', 'max:255'], 'ambito' => ['nullable', 'in:esta,seguintes']]);
        if (($v['ambito'] ?? 'esta') === 'seguintes') { // UC-04 (CR-01)
            $n = $this->pedidos->cancelarSerie($pedido, $request->user(), $v['motivo'] ?? null);

            return redirect()->route('utente.pedido', [$utente, $pedido])->with('sucesso', "Cancelados {$n} pedidos da série (este e os seguintes).");
        }
        $this->pedidos->cancelar($pedido, $request->user(), $v['motivo'] ?? null);

        return redirect()->route('utente.pedido', [$utente, $pedido])->with('sucesso', 'Pedido cancelado.');
    }

    /** UC-02 */
    public function perfil(Request $request, Utente $utente): View
    {
        $this->autorizar($request, $utente);

        return view('utente.perfil', ['utente' => $utente, 'graus' => GrauMobilidade::cases()]);
    }

    public function guardarPerfil(Request $request, Utente $utente): RedirectResponse
    {
        $this->autorizar($request, $utente);
        $this->perfis->atualizar($utente, $request->only('grau_mobilidade', 'condicionantes', 'morada_recolha'));

        return redirect()->route('utente.painel', $utente)->with('sucesso', 'Perfil guardado.');
    }

    /** BR-09: só o próprio utente ou o familiar associado. */
    private function autorizar(Request $request, Utente $utente): void
    {
        abort_unless($this->perfis->podeVer($request->user(), $utente), 403);
    }

    private function autorizarPedido(Request $request, Utente $utente, PedidoTransporte $pedido): void
    {
        $this->autorizar($request, $utente);
        abort_unless($pedido->utente_id === $utente->id, 404);
    }

    /** O utente do pedido é sempre o da rota, nunca o enviado no formulário. */
    private function dados(Request $request, Utente $utente): array
    {
        return [...$request->only(PedidoController::CAMPOS), 'utente_id' => $utente->id];
    }
}
