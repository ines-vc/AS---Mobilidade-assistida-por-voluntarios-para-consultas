<?php

namespace App\Modules\Matching\Services;

use App\Infraestrutura\Mapas\MapsGateway;
use App\Modules\FrotaParceiros\Models\ViaturaAdaptada;
use App\Modules\FrotaParceiros\Services\FrotaService;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Missoes\Services\MissaoService;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** UC-05 Calcular e Atribuir Frota/Voluntário (UC-05.S1 e UC-05.S2; regras de seleção na BR-10). */
class MatchingService
{
    public function __construct(
        private readonly MapsGateway $mapas,
        private readonly MissaoService $missoes,
        private readonly NotificacaoService $notificacoes,
        private readonly FrotaService $frota,
    ) {}

    /**
     * Passo 1: corre o motor para todos os pedidos "Pendente de Triagem", por ordem da consulta
     * (dois pedidos para o mesmo recurso: o primeiro reserva-o — BR-10).
     *
     * @return list<array{pedido_id:int, utente:string, atribuido:bool, recurso:?string, tipo_recurso:?string, voluntario:?string, distancia_km:?float, duracao_ms:float, motivo:?string}>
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
                'recurso' => $missao?->recursoNome(),
                'tipo_recurso' => $missao ? ($missao->viatura_id ? 'viatura' : 'voluntario') : null,
                'voluntario' => $missao?->voluntario?->nome,
                'distancia_km' => $missao?->distancia_km,
                'duracao_ms' => round($duracaoMs, 2),
                'motivo' => $missao ? null : ($pedido->utente->grau_mobilidade->exigeViaturaAdaptada()
                    ? 'Sem viatura adaptada disponível no horário (BR-02)'
                    : 'Sem voluntário compatível e disponível no horário'),
            ];
        })->all();
    }

    /**
     * Passos 2 a 6 para um pedido (BR-10): (1) exclusão dos recursos não elegíveis, (2) ordenação pela
     * distância ao ponto de recolha, (3) desempate por menos missões concluídas nos últimos 30 dias e
     * pelo identificador. Devolve a missão criada, ou null se não houver recurso elegível.
     */
    public function atribuir(PedidoTransporte $pedido): ?Missao
    {
        $missao = DB::transaction(function () use ($pedido) {
            $pedidoBloqueado = PedidoTransporte::with('utente')->lockForUpdate()->find($pedido->id);
            if (! $pedidoBloqueado || $pedidoBloqueado->estado !== EstadoPedido::PendenteTriagem || $pedidoBloqueado->recolha_latitude === null) {
                return null;
            }

            $melhor = $this->elegiveis($pedidoBloqueado)
                ->map(fn ($recurso) => [
                    'recurso' => $recurso,
                    'distancia' => round($this->mapas->distanciaKm($recurso->latitude, $recurso->longitude,
                        $pedidoBloqueado->recolha_latitude, $pedidoBloqueado->recolha_longitude), 2),
                    'missoes30' => $this->missoes->concluidasUltimos30Dias($recurso),
                    'tipo' => $recurso instanceof Voluntario ? 0 : 1,
                ])
                ->sort(fn ($a, $b) => [$a['distancia'], $a['missoes30'], $a['tipo'], $a['recurso']->id]
                    <=> [$b['distancia'], $b['missoes30'], $b['tipo'], $b['recurso']->id])
                ->first();

            if (! $melhor) {
                return null;
            }

            $missao = $this->missoes->criarAtribuida($pedidoBloqueado, $melhor['recurso'], $melhor['distancia']);
            $pedidoBloqueado->update(['estado' => EstadoPedido::Atribuido]);

            return $missao->load('voluntario.user', 'viatura');
        });

        if (! $missao) {
            return null;
        }

        // Passo 5: notificar o voluntário, ou o gestor quando é uma viatura de parceiro
        if ($missao->voluntario?->user) {
            $this->notificacoes->notificar(
                $missao->voluntario->user, 'missao_atribuida', 'Nova missão atribuída',
                "Transporte de {$pedido->utente->nome} para {$pedido->dataHoraLocal()}. Abra a App para aceitar.",
                ['missao_id' => $missao->id],
            );
        } elseif ($missao->viatura) {
            $this->notificacoes->notificarGestores(
                'viatura_reservada', 'Viatura adaptada reservada',
                "{$missao->viatura->nome()} reservada para o transporte de {$pedido->utente->nome} ({$pedido->dataHoraLocal()}).",
                ['missao_id' => $missao->id, 'pedido_id' => $pedido->id],
            );
        }

        return $missao;
    }

    /**
     * BR-10 (1) e BR-02: recursos que podem fazer o pedido. A incompatibilidade com a mobilidade é uma
     * condição de exclusão — a proximidade nunca a compensa.
     *
     * @return Collection<int, Voluntario|ViaturaAdaptada>
     */
    public function elegiveis(PedidoTransporte $pedido): Collection
    {
        [$inicio, $fim] = MissaoService::janela($pedido);
        $exigeAdaptada = $pedido->utente->grau_mobilidade->exigeViaturaAdaptada();

        $voluntarios = Voluntario::with('user')
            ->where('autorizado', true)
            ->where('disponivel', true)
            ->when($exigeAdaptada, fn ($q) => $q->where('tipo_veiculo', 'adaptado'))
            ->lockForUpdate()
            ->get();

        // UC-05.S2: viaturas adaptadas de parceiros só para mobilidade severa (A1)
        $viaturas = $exigeAdaptada
            ? ViaturaAdaptada::where('ativa', true)->lockForUpdate()->get()
                ->filter(fn (ViaturaAdaptada $v) => $this->frota->estaDisponivel($v, $inicio, $fim))
            : collect();

        return $voluntarios->toBase()->merge($viaturas)
            ->reject(fn ($recurso) => $this->missoes->ocupadoNaJanela($recurso, $inicio, $fim))
            ->values();
    }
}
