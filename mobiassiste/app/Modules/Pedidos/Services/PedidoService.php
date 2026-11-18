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
     * @return array dados normalizados, incluindo o estado previsto (BR-01) e o canal (UC-01.S2)
     */
    public function validar(array $dados, User $autor): array
    {
        $v = Validator::make($dados, [
            'utente_id' => ['required', 'integer', 'exists:utentes,id'],
            'unidade_saude_id' => ['required', 'integer', 'exists:unidades_saude,id'],
            'data' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
            'numero_consulta' => ['required', 'string', 'max:30'],
            'ponto_recolha' => ['required', 'string', 'max:255'],
            'condicionantes' => ['nullable', 'string', 'max:500'],
        ], [
            'required' => 'Este campo é obrigatório.',
        ])->validate();

        $utente = Utente::with('ipss')->findOrFail($v['utente_id']);
        if (! $utente->elegivel()) { // BR-03
            throw ValidationException::withMessages([
                'utente_id' => 'O utente não tem elegibilidade social ativa: não está sinalizado por uma IPSS parceira (BR-03).',
            ]);
        }

        $consulta = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$v['data']} {$v['hora']}", config('mobiassiste.fuso_local'))->utc();
        if ($consulta->isPast()) {
            throw ValidationException::withMessages(['data' => 'A data e hora da consulta já passaram.']);
        }

        return [
            ...$v,
            'data_hora_consulta' => $consulta,
            'estado' => $this->estadoInicial($consulta),
            'canal' => $this->canalPara($autor),
        ];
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

    /** UC-01.S2: o pedido registado pelo operador da IPSS é do canal assistido. */
    public function canalPara(User $autor): string
    {
        return $autor->perfil === Perfil::OperadorIpss ? 'assistido' : 'portal';
    }

    /** UC-01 passos 5 e 6: regista o pedido e confirma ao ator. */
    public function submeter(array $dados, User $autor): PedidoTransporte
    {
        $v = $this->validar($dados, $autor);
        $utente = Utente::findOrFail($v['utente_id']);

        $pedido = DB::transaction(fn () => PedidoTransporte::create([
            'utente_id' => $utente->id,
            'unidade_saude_id' => $v['unidade_saude_id'],
            'numero_consulta' => $v['numero_consulta'],
            'data_hora_consulta' => $v['data_hora_consulta'],
            'ponto_recolha' => $v['ponto_recolha'],
            'recolha_latitude' => $utente->latitude,
            'recolha_longitude' => $utente->longitude,
            'condicionantes' => $v['condicionantes'] ?? null,
            'canal' => $v['canal'],
            'criado_por' => $autor->id,
            'estado' => $v['estado'],
        ]));

        $this->notificacoes->notificar(
            $autor, 'pedido_registado', 'Pedido registado',
            "O pedido de transporte de {$utente->nome} para {$pedido->dataHoraLocal()} ficou \"{$pedido->estado->value}\".",
            ['pedido_id' => $pedido->id],
        );

        if ($pedido->estado === EstadoPedido::SobValidacao) { // UC-01.S3
            $this->notificacoes->notificarGestores(
                'validacao_urgente', 'Validação urgente',
                "Pedido #{$pedido->id} de {$utente->nome} com menos de 24 h de antecedência ({$pedido->dataHoraLocal()}).",
                ['pedido_id' => $pedido->id],
            );
        }

        return $pedido;
    }

    /** UC-03: histórico do utente, opcionalmente filtrado por estado (A1). */
    public function historico(Utente $utente, ?EstadoPedido $estado = null): Collection
    {
        return PedidoTransporte::with('missao.voluntario', 'unidadeSaude')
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

        $tardio = now()->diffInMinutes($pedido->data_hora_consulta, false) < self::LIMITE_CANCELAMENTO_TARDIO_HORAS * 60;

        DB::transaction(function () use ($pedido, $motivo, $tardio) {
            $pedido->update([
                'estado' => EstadoPedido::Cancelado,
                'motivo_cancelamento' => $motivo,
                'cancelamento_tardio' => $tardio,
                'cancelado_em' => now(),
            ]);
            $this->missoes->cancelarPorPedido($pedido, $tardio);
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
