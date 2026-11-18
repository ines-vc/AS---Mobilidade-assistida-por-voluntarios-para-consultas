<?php

namespace App\Modules\Missoes\Services;

use App\Modules\BancoTempo\Services\BancoTempoService;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use DateTimeInterface;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** UC-08 Realizar Missão de Transporte: máquina de estados e carimbos temporais. */
class MissaoService
{
    /** Janela (horas) em torno da consulta em que um voluntário fica ocupado por uma missão ativa. */
    public const JANELA_OCUPACAO_HORAS = 4;

    /** etapa => [estado de origem, estado de destino, coluna do carimbo] */
    private const TRANSICOES = [
        'aceitar' => [EstadoMissao::Atribuida, EstadoMissao::Aceite, 'aceite_em'],
        'recolha' => [EstadoMissao::Aceite, EstadoMissao::EmRecolha, 'recolha_em'],
        'chegada' => [EstadoMissao::EmRecolha, EstadoMissao::EmConsulta, 'chegada_em'],
        'regresso' => [EstadoMissao::EmConsulta, EstadoMissao::EmRegresso, 'regresso_em'],
        'concluir' => [EstadoMissao::EmRegresso, EstadoMissao::Concluida, 'concluida_em'],
    ];

    public function __construct(
        private readonly NotificacaoService $notificacoes,
        private readonly BancoTempoService $bancoTempo,
    ) {}

    public function criarAtribuida(PedidoTransporte $pedido, Voluntario $voluntario, float $distanciaKm): Missao
    {
        return Missao::create([
            'pedido_id' => $pedido->id,
            'voluntario_id' => $voluntario->id,
            'estado' => EstadoMissao::Atribuida,
            'distancia_km' => round($distanciaKm, 2),
            'atribuida_em' => now(),
        ]);
    }

    public function aceitar(Missao $missao): Missao
    {
        return $this->transitar($missao, 'aceitar');
    }

    /** @param  'recolha'|'chegada'|'regresso'  $etapa */
    public function checkin(Missao $missao, string $etapa): Missao
    {
        if (! in_array($etapa, ['recolha', 'chegada', 'regresso'], true)) {
            throw new DomainException("Etapa desconhecida: {$etapa}.");
        }

        return $this->transitar($missao, $etapa);
    }

    /** Encerra a missão, conclui o pedido e credita as horas (BR-04) na mesma transação. */
    public function concluir(Missao $missao): Missao
    {
        return DB::transaction(function () use ($missao) {
            $missao = $this->transitar($missao, 'concluir');
            $missao->pedido->update(['estado' => EstadoPedido::Concluido]);
            $this->bancoTempo->creditarMissao($missao);

            return $missao;
        });
    }

    private function transitar(Missao $missao, string $etapa): Missao
    {
        [$origem, $destino, $carimbo] = self::TRANSICOES[$etapa];

        if ($missao->estado !== $origem) {
            throw new DomainException("A missão está \"{$missao->estado->value}\"; não é possível passar a \"{$destino->value}\".");
        }

        $missao->update(['estado' => $destino, $carimbo => now()]);

        return $missao->refresh();
    }

    /** Próxima ação do voluntário na App (um botão por etapa; RNF-03). */
    public function proximaAcao(Missao $missao): ?array
    {
        return match ($missao->estado) {
            EstadoMissao::Atribuida => ['id' => 'aceitar', 'rotulo' => 'Aceitar missão', 'url' => "/api/v1/missoes/{$missao->id}/aceitacao", 'corpo' => null],
            EstadoMissao::Aceite => ['id' => 'recolha', 'rotulo' => 'Confirmar recolha do utente', 'url' => "/api/v1/missoes/{$missao->id}/checkins", 'corpo' => ['etapa' => 'recolha']],
            EstadoMissao::EmRecolha => ['id' => 'chegada', 'rotulo' => 'Cheguei à unidade de saúde', 'url' => "/api/v1/missoes/{$missao->id}/checkins", 'corpo' => ['etapa' => 'chegada']],
            EstadoMissao::EmConsulta => ['id' => 'regresso', 'rotulo' => 'Iniciar regresso', 'url' => "/api/v1/missoes/{$missao->id}/checkins", 'corpo' => ['etapa' => 'regresso']],
            EstadoMissao::EmRegresso => ['id' => 'concluir', 'rotulo' => 'Concluir missão', 'url' => "/api/v1/missoes/{$missao->id}/conclusao", 'corpo' => null],
            default => null,
        };
    }

    /** @return Collection<int, Missao> */
    public function ativasDe(Voluntario $voluntario): Collection
    {
        return Missao::with('pedido.utente', 'pedido.unidadeSaude')
            ->where('voluntario_id', $voluntario->id)
            ->whereIn('estado', EstadoMissao::ativos())
            ->get()
            ->sortBy(fn (Missao $m) => $m->pedido->data_hora_consulta)
            ->values();
    }

    /** O voluntário tem uma missão ativa perto deste horário? (disponibilidade, UC-04 e UC-05) */
    public function ocupadoNoHorario(Voluntario $voluntario, DateTimeInterface $dataHora): bool
    {
        $inicio = \Carbon\CarbonImmutable::instance($dataHora)->subHours(self::JANELA_OCUPACAO_HORAS);
        $fim = \Carbon\CarbonImmutable::instance($dataHora)->addHours(self::JANELA_OCUPACAO_HORAS);

        return Missao::where('voluntario_id', $voluntario->id)
            ->whereIn('estado', EstadoMissao::ativos())
            ->whereHas('pedido', fn ($q) => $q->whereBetween('data_hora_consulta', [$inicio, $fim]))
            ->exists();
    }

    /** UC-04: cancela a missão ativa do pedido e avisa o voluntário. */
    public function cancelarPorPedido(PedidoTransporte $pedido, bool $tardio): ?Missao
    {
        $missao = Missao::with('voluntario.user')
            ->where('pedido_id', $pedido->id)
            ->whereIn('estado', EstadoMissao::ativos())
            ->first();

        if (! $missao) {
            return null;
        }

        $missao->update(['estado' => EstadoMissao::Cancelada, 'cancelada_em' => now()]);

        if ($missao->voluntario->user) {
            $this->notificacoes->notificar(
                $missao->voluntario->user,
                $tardio ? 'missao_cancelada_tardia' : 'missao_cancelada',
                $tardio ? 'Missão cancelada em cima da hora' : 'Missão cancelada',
                "A missão de {$pedido->dataHoraLocal()} para {$pedido->utente->nome} foi cancelada."
                    .($pedido->motivo_cancelamento ? " Motivo: {$pedido->motivo_cancelamento}." : ''),
                ['missao_id' => $missao->id, 'pedido_id' => $pedido->id],
            );
        }

        return $missao->refresh();
    }

    /** UC-11: missão do utente que está na consulta indicada pelo hospital. */
    public function emConsulta(int $unidadeSaudeId, string $numeroConsulta): ?Missao
    {
        return Missao::with('pedido', 'voluntario.user')
            ->where('estado', EstadoMissao::EmConsulta)
            ->whereHas('pedido', fn ($q) => $q
                ->where('unidade_saude_id', $unidadeSaudeId)
                ->where('numero_consulta', $numeroConsulta))
            ->first();
    }

    /** UC-11 passos 4 a 6: notifica o voluntário com a rota de regresso e regista os carimbos (BR-05). */
    public function registarFimConsulta(Missao $missao, DateTimeInterface $ocorridoEm, string $urlRota): Missao
    {
        $missao->update(['fim_consulta_em' => $ocorridoEm, 'alerta_regresso_em' => now()]);

        if ($missao->voluntario->user) {
            $this->notificacoes->notificar(
                $missao->voluntario->user,
                'fim_consulta',
                'Fim de consulta',
                "A consulta nº {$missao->pedido->numero_consulta} terminou. Pode iniciar o regresso.",
                ['missao_id' => $missao->id, 'url_rota' => $urlRota],
            );
        }

        return $missao->refresh();
    }
}
