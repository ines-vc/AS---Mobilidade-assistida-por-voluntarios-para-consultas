<?php

namespace App\Modules\Pedidos\Services;

use App\Models\User;
use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\Services\MissaoService;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Perfis\Models\Utente;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** UC-01 Solicitar, UC-03 Consultar e UC-04 Cancelar pedidos de transporte. */
class PedidoService
{
    /** BR-01 */
    public const ANTECEDENCIA_MINIMA_HORAS = 24;

    /** UC-04.S2 */
    public const LIMITE_CANCELAMENTO_TARDIO_HORAS = 2;

    public function __construct(
        private readonly NotificacaoService $notificacoes,
        private readonly MissaoService $missoes,
    ) {}

    /**
     * UC-01 passo 4: valida o formulário e as regras de agendamento.
     *
     * @return array dados normalizados, com o canal (UC-01.S2, UC-15) e a lista de ocorrências
     *               (uma, ou várias numa consulta recorrente — BR-08), cada uma com consulta,
     *               recolha (BR-07) e estado previsto (BR-01)
     */
    public function validar(array $dados, User $autor): array
    {
        $periodicidades = array_keys(config('mobiassiste.periodicidades'));

        $v = Validator::make($dados, [
            'utente_id' => ['required', 'integer', 'exists:utentes,id'],
            'unidade_saude_id' => ['required', 'integer', 'exists:unidades_saude,id'],
            'data' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
            'hora_recolha' => ['required', 'date_format:H:i'],                       // BR-07
            'numero_consulta' => ['required', 'string', 'max:30'],
            'ponto_recolha' => ['required', 'string', 'max:255'],
            'condicionantes' => ['nullable', 'string', 'max:500'],
            'recorrente' => ['nullable', 'boolean'],                                // BR-08
            'periodicidade' => ['nullable', 'required_if:recorrente,1', 'in:'.implode(',', $periodicidades)],
            'data_fim' => ['nullable', 'required_if:recorrente,1', 'date_format:Y-m-d'],
        ], [
            'required' => 'Este campo é obrigatório.',
            'required_if' => 'Este campo é obrigatório numa consulta recorrente.',
        ])->validate();

        $utente = Utente::with('ipss')->findOrFail($v['utente_id']);
        if (! $utente->elegivel()) { // BR-03
            throw ValidationException::withMessages([
                'utente_id' => 'O utente não tem elegibilidade social ativa: não está sinalizado por uma IPSS parceira (BR-03).',
            ]);
        }

        if ($v['hora_recolha'] >= $v['hora']) { // BR-07
            throw ValidationException::withMessages([
                'hora_recolha' => 'A hora de recolha tem de ser anterior à hora da consulta.',
            ]);
        }

        $fuso = config('mobiassiste.fuso_local');
        $primeira = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$v['data']} {$v['hora']}", $fuso);
        if ($primeira->isPast()) {
            throw ValidationException::withMessages(['data' => 'A data e hora da consulta já passaram.']);
        }

        $recorrente = (bool) ($v['recorrente'] ?? false);
        $datas = $recorrente
            ? $this->ocorrencias($primeira, $v['periodicidade'], CarbonImmutable::createFromFormat('Y-m-d', $v['data_fim'], $fuso))
            : [$primeira];

        [$hRecolha, $mRecolha] = array_map('intval', explode(':', $v['hora_recolha']));

        return [
            ...$v,
            'recorrente' => $recorrente,
            'canal' => $this->canalPara($autor),
            'ocorrencias' => array_map(fn (CarbonImmutable $consulta) => [
                'consulta' => $consulta->utc(),
                'recolha' => $consulta->setTime($hRecolha, $mRecolha)->utc(),
                'estado' => $this->estadoInicial($consulta),
            ], $datas),
        ];
    }

    /**
     * BR-08: datas das consultas de uma série recorrente, da primeira até à data-limite (incluída).
     *
     * @return list<CarbonImmutable> em hora local
     */
    public function ocorrencias(CarbonImmutable $primeira, string $periodicidade, CarbonImmutable $dataFim): array
    {
        $limite = $dataFim->endOfDay();

        if ($limite->lt($primeira->startOfDay())) {
            throw ValidationException::withMessages([
                'data_fim' => 'A data-limite tem de ser igual ou posterior à primeira consulta.',
            ]);
        }
        $maxMeses = config('mobiassiste.recorrencia_max_meses');
        if ($limite->gt($primeira->addMonthsNoOverflow($maxMeses)->endOfDay())) {
            throw ValidationException::withMessages([
                'data_fim' => "A data-limite pode ser no máximo {$maxMeses} meses depois da primeira consulta.",
            ]);
        }

        $datas = [];
        for ($k = 0; ; $k++) {
            // Calculado sempre a partir da primeira data, para o mensal manter o dia do mês (ex.: 31 → 28/02 → 31/03).
            $data = match ($periodicidade) {
                'semanal' => $primeira->addWeeks($k),
                'quinzenal' => $primeira->addWeeks(2 * $k),
                'mensal' => $primeira->addMonthsNoOverflow($k),
            };
            if ($data->gt($limite)) {
                break;
            }
            $datas[] = $data;
        }

        return $datas;
    }

    /** BR-01: ≥ 24 h → Pendente de Triagem; < 24 h → Sob Validação da IPSS. */
    public function estadoInicial(DateTimeInterface $consulta, ?DateTimeInterface $agora = null): EstadoPedido
    {
        $agora = CarbonImmutable::instance($agora ?? now());
        $minutos = $agora->diffInMinutes($consulta, false);

        return $minutos >= self::ANTECEDENCIA_MINIMA_HORAS * 60
            ? EstadoPedido::PendenteTriagem
            : EstadoPedido::SobValidacao;
    }

    /** Canal do pedido: operador da IPSS → assistido (UC-01.S2); utente/familiar → app (UC-15); restantes → portal. */
    public function canalPara(User $autor): string
    {
        return match ($autor->perfil) {
            Perfil::OperadorIpss => 'assistido',
            Perfil::Utente, Perfil::Familiar => 'app',
            default => 'portal',
        };
    }

    /**
     * UC-01 passos 5 e 6: regista o pedido (ou um por ocorrência — A2) e confirma ao ator.
     *
     * @return PedidoTransporte o primeiro pedido registado
     */
    public function submeter(array $dados, User $autor): PedidoTransporte
    {
        $v = $this->validar($dados, $autor);
        $utente = Utente::findOrFail($v['utente_id']);
        $serieId = $v['recorrente'] ? (string) Str::uuid() : null;

        $pedidos = DB::transaction(fn () => collect($v['ocorrencias'])->map(fn (array $o) => PedidoTransporte::create([
            'utente_id' => $utente->id,
            'unidade_saude_id' => $v['unidade_saude_id'],
            'numero_consulta' => $v['numero_consulta'],
            'data_hora_consulta' => $o['consulta'],
            'data_hora_recolha' => $o['recolha'],
            'ponto_recolha' => $v['ponto_recolha'],
            'recolha_latitude' => $utente->latitude,
            'recolha_longitude' => $utente->longitude,
            'condicionantes' => $v['condicionantes'] ?? null,
            'canal' => $v['canal'],
            'criado_por' => $autor->id,
            'estado' => $o['estado'],
            'serie_id' => $serieId,
            'periodicidade' => $serieId ? $v['periodicidade'] : null,
            'serie_fim' => $serieId ? $v['data_fim'] : null,
        ])));

        $primeiro = $pedidos->first();
        $this->notificacoes->notificar(
            $autor, 'pedido_registado', $pedidos->count() > 1 ? 'Pedidos registados' : 'Pedido registado',
            $pedidos->count() > 1
                ? "Foram registados {$pedidos->count()} pedidos de transporte de {$utente->nome} ({$primeiro->rotuloPeriodicidade()}, de {$primeiro->dataHoraLocal()} até {$primeiro->serie_fim->format('d/m/Y')})."
                : "O pedido de transporte de {$utente->nome} para {$primeiro->dataHoraLocal()} ficou \"{$primeiro->estado->value}\".",
            ['pedido_id' => $primeiro->id, 'serie_id' => $serieId],
        );

        $pedidos->where('estado', EstadoPedido::SobValidacao)->each(fn (PedidoTransporte $p) => // UC-01.S3
            $this->notificacoes->notificarGestores(
                'validacao_urgente', 'Validação urgente',
                "Pedido #{$p->id} de {$utente->nome} com menos de 24 h de antecedência ({$p->dataHoraLocal()}).",
                ['pedido_id' => $p->id],
            ));

        return $primeiro;
    }

    /** UC-03: histórico do utente, opcionalmente filtrado por estado (A1). */
    public function historico(Utente $utente, ?EstadoPedido $estado = null): Collection
    {
        return PedidoTransporte::with('missao.voluntario', 'missao.viatura', 'unidadeSaude')
            ->where('utente_id', $utente->id)
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('data_hora_consulta')
            ->get();
    }

    /** UC-04: cancela o pedido, liberta o voluntário e trata o cancelamento tardio (E1). */
    public function cancelar(PedidoTransporte $pedido, User $autor, ?string $motivo = null): PedidoTransporte
    {
        if (! $pedido->estado->cancelavel()) {
            throw ValidationException::withMessages([
                'pedido' => "Um pedido \"{$pedido->estado->value}\" não pode ser cancelado.",
            ]);
        }

        // BR-07: a hora da viagem é a hora de recolha
        $tardio = now()->diffInMinutes($pedido->horaViagem(), false) < self::LIMITE_CANCELAMENTO_TARDIO_HORAS * 60;

        DB::transaction(function () use ($pedido, $motivo, $tardio) {
            $pedido->update([
                'estado' => EstadoPedido::Cancelado,
                'motivo_cancelamento' => $motivo,
                'cancelamento_tardio' => $tardio,
                'cancelado_em' => now(),
            ]);
            $this->missoes->cancelarPorPedido($pedido, $tardio);
            $pedido->servicoRecurso()->where('estado', 'aceite')->update(['estado' => 'cancelado']); // UC-07
        });

        if ($tardio) {
            $this->notificacoes->notificarGestores(
                'cancelamento_tardio', 'Cancelamento tardio',
                "O pedido #{$pedido->id} de {$pedido->utente->nome} ({$pedido->dataHoraLocal()}) foi cancelado a menos de 2 h da viagem.",
                ['pedido_id' => $pedido->id],
            );
        }

        return $pedido->refresh();
    }
}
