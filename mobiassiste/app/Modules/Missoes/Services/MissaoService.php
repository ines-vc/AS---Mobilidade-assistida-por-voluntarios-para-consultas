<?php

namespace App\Modules\Missoes\Services;

use App\Modules\BancoTempo\Services\BancoTempoService;
use App\Modules\FrotaParceiros\Models\ViaturaAdaptada;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** UC-08 Realizar Missão de Transporte: máquina de estados e carimbos temporais. */
class MissaoService
{
    /** BR-10: a janela reservada vai da hora de recolha até à consulta + 2 h (consulta e regresso). */
    public const CONSULTA_E_REGRESSO_HORAS = 2;

    /** Antecedência da recolha usada quando o pedido não tem hora de recolha (anterior ao CR-01). */
    public const RECOLHA_POR_OMISSAO_MINUTOS = 45;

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

    public function criarAtribuida(PedidoTransporte $pedido, Voluntario|ViaturaAdaptada $recurso, float $distanciaKm): Missao
    {
        return Missao::create([
            'pedido_id' => $pedido->id,
            'voluntario_id' => $recurso instanceof Voluntario ? $recurso->id : null,
            'viatura_id' => $recurso instanceof ViaturaAdaptada ? $recurso->id : null,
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

    /**
     * BR-10: janela reservada por uma missão do pedido — da recolha até à consulta + 2 h.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function janela(PedidoTransporte $pedido): array
    {
        return [
            $pedido->data_hora_recolha ?? $pedido->data_hora_consulta->subMinutes(self::RECOLHA_POR_OMISSAO_MINUTOS),
            $pedido->data_hora_consulta->addHours(self::CONSULTA_E_REGRESSO_HORAS),
        ];
    }

    /** O recurso tem uma missão ativa cuja janela se sobrepõe a [início, fim]? (BR-10) */
    public function ocupadoNaJanela(Voluntario|ViaturaAdaptada $recurso, CarbonImmutable $inicio, CarbonImmutable $fim): bool
    {
        return Missao::with('pedido')
            ->where($recurso instanceof Voluntario ? 'voluntario_id' : 'viatura_id', $recurso->id)
            ->whereIn('estado', EstadoMissao::ativos())
            ->get()
            ->contains(function (Missao $m) use ($inicio, $fim) {
                [$ini, $f] = self::janela($m->pedido);

                return $ini->lt($fim) && $f->gt($inicio);
            });
    }

    /** O voluntário está ocupado para uma consulta a esta hora? (janela de um pedido sem hora de recolha) */
    public function ocupadoNoHorario(Voluntario $voluntario, DateTimeInterface $consulta): bool
    {
        $consulta = CarbonImmutable::instance($consulta);

        return $this->ocupadoNaJanela($voluntario,
            $consulta->subMinutes(self::RECOLHA_POR_OMISSAO_MINUTOS), $consulta->addHours(self::CONSULTA_E_REGRESSO_HORAS));
    }

    /** BR-10 (desempate): missões concluídas pelo recurso nos últimos 30 dias. */
    public function concluidasUltimos30Dias(Voluntario|ViaturaAdaptada $recurso): int
    {
        return Missao::where($recurso instanceof Voluntario ? 'voluntario_id' : 'viatura_id', $recurso->id)
            ->where('estado', EstadoMissao::Concluida)
            ->where('concluida_em', '>=', now()->subDays(30))
            ->count();
    }

    /** UC-04: cancela a missão ativa do pedido e avisa o voluntário. */
    public function cancelarPorPedido(PedidoTransporte $pedido, bool $tardio): ?Missao
    {
        $missao = Missao::with('voluntario.user', 'viatura')
            ->where('pedido_id', $pedido->id)
            ->whereIn('estado', EstadoMissao::ativos())
            ->first();

        if (! $missao) {
            return null;
        }

        $missao->update(['estado' => EstadoMissao::Cancelada, 'cancelada_em' => now()]);

        if ($missao->viatura) { // UC-05.S2: a viatura do parceiro fica livre; o gestor é avisado
            $this->notificacoes->notificarGestores('viatura_libertada', 'Viatura libertada',
                "A viatura {$missao->viatura->matricula} ficou livre: o pedido #{$pedido->id} foi cancelado.", ['missao_id' => $missao->id]);
        }

        if ($missao->voluntario?->user) {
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

        if ($missao->voluntario?->user) {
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
