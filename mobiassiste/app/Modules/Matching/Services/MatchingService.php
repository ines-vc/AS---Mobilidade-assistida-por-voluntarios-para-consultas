<?php

namespace App\Modules\Matching\Services;

use App\Infraestrutura\Mapas\MapsGateway;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Missoes\Services\MissaoService;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Illuminate\Support\Facades\DB;

/** UC-05 Calcular e Atribuir Frota/Voluntário (fluxo básico, UC-05.S1). */
class MatchingService
{
    public function __construct(
        private readonly MapsGateway $mapas,
        private readonly MissaoService $missoes,
        private readonly NotificacaoService $notificacoes,
    ) {}

    /**
     * Passo 1: corre o motor para todos os pedidos "Pendente de Triagem".
     *
     * @return list<array{pedido_id:int, utente:string, atribuido:bool, voluntario:?string, distancia_km:?float, duracao_ms:float, motivo:?string}>
     */
    public function executar(): array
    {
        $pedidos = PedidoTransporte::with('utente')
            ->where('estado', EstadoPedido::PendenteTriagem)
            ->orderBy('data_hora_consulta')
            ->get();

        return $pedidos->map(function (PedidoTransporte $pedido) {
            $inicio = hrtime(true);
            $missao = $this->atribuir($pedido);
            $duracaoMs = (hrtime(true) - $inicio) / 1e6;

            return [
                'pedido_id' => $pedido->id,
                'utente' => $pedido->utente->nome,
                'atribuido' => $missao !== null,
                'voluntario' => $missao?->voluntario->nome,
                'distancia_km' => $missao?->distancia_km,
                'duracao_ms' => round($duracaoMs, 2),
                'motivo' => $missao ? null : 'Sem voluntário compatível e disponível no horário',
            ];
        })->all();
    }

    /** Passos 2 a 6 para um pedido. Devolve a missão criada, ou null se não houver recurso compatível. */
    public function atribuir(PedidoTransporte $pedido): ?Missao
    {
        $grau = $pedido->utente->grau_mobilidade;

        $candidatos = Voluntario::with('user')
            ->where('autorizado', true)
            ->where('disponivel', true)
            // BR-02: mobilidade severa só com viatura adaptada
            ->when($grau->exigeViaturaAdaptada(), fn ($q) => $q->where('tipo_veiculo', 'adaptado'))
            ->get()
            ->reject(fn (Voluntario $v) => $this->missoes->ocupadoNoHorario($v, $pedido->data_hora_consulta));

        if ($candidatos->isEmpty() || $pedido->recolha_latitude === null) {
            return null; // E1 (reencaminhamento UC-07) fica para o UC-05.S3
        }

        // Passo 4: maior pontuação = menor distância ao ponto de recolha
        $melhor = $candidatos
            ->map(fn (Voluntario $v) => [
                'voluntario' => $v,
                'distancia' => $this->mapas->distanciaKm($v->latitude, $v->longitude, $pedido->recolha_latitude, $pedido->recolha_longitude),
            ])
            ->sortBy('distancia')
            ->first();

        $missao = DB::transaction(function () use ($pedido, $melhor) {
            $missao = $this->missoes->criarAtribuida($pedido, $melhor['voluntario'], $melhor['distancia']);
            $pedido->update(['estado' => EstadoPedido::Atribuido]);

            return $missao;
        });

        if ($melhor['voluntario']->user) { // Passo 5
            $this->notificacoes->notificar(
                $melhor['voluntario']->user, 'missao_atribuida', 'Nova missão atribuída',
                "Transporte de {$pedido->utente->nome} para {$pedido->dataHoraLocal()}. Abra a App para aceitar.",
                ['missao_id' => $missao->id],
            );
        }

        return $missao->load('voluntario');
    }
}
