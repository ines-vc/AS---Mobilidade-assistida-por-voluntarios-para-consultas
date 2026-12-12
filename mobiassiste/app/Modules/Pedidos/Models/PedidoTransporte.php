<?php

namespace App\Modules\Pedidos\Models;

use App\Models\User;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\OperadoresRecurso\Models\ServicoRecurso;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Perfis\Models\Utente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PedidoTransporte extends Model
{
    protected $table = 'pedidos_transporte';

    protected $fillable = [
        'utente_id', 'unidade_saude_id', 'numero_consulta', 'data_hora_consulta', 'data_hora_recolha', 'recolha_origem', 'motivo_validacao', 'ponto_recolha',
        'recolha_latitude', 'recolha_longitude', 'condicionantes', 'canal', 'criado_por', 'estado',
        'motivo_cancelamento', 'cancelamento_tardio', 'cancelado_em', 'serie_id', 'periodicidade', 'serie_fim',
    ];

    protected function casts(): array
    {
        return [
            'data_hora_consulta' => 'immutable_datetime',
            'data_hora_recolha' => 'immutable_datetime',
            'serie_fim' => 'immutable_date',
            'ponto_recolha' => 'encrypted',   // ADR-007
            'condicionantes' => 'encrypted',  // ADR-007
            'recolha_latitude' => 'float',
            'recolha_longitude' => 'float',
            'estado' => EstadoPedido::class,
            'cancelamento_tardio' => 'boolean',
            'cancelado_em' => 'immutable_datetime',
        ];
    }

    public function utente(): BelongsTo
    {
        return $this->belongsTo(Utente::class);
    }

    public function unidadeSaude(): BelongsTo
    {
        return $this->belongsTo(UnidadeSaude::class);
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    /** Missão mais recente associada ao pedido (voluntário atribuído). */
    public function missao(): HasOne
    {
        return $this->hasOne(Missao::class, 'pedido_id')->latestOfMany();
    }

    /** Serviço de operador de recurso (UC-07), se o pedido foi reencaminhado. */
    public function servicoRecurso(): HasOne
    {
        return $this->hasOne(ServicoRecurso::class, 'pedido_id')->latestOfMany();
    }

    /** Quem faz o transporte: voluntário, viatura adaptada ou operador de recurso; "—" se ninguém. */
    public function recursoAtribuido(): string
    {
        if ($this->missao && $this->missao->estado !== EstadoMissao::Cancelada) {
            return $this->missao->recursoNome();
        }
        if ($this->servicoRecurso && $this->servicoRecurso->estado === ServicoRecurso::ACEITE) {
            return $this->servicoRecurso->descricao();
        }

        return '—';
    }

    public function dataHoraLocal(): string
    {
        return $this->data_hora_consulta->timezone(config('mobiassiste.fuso_local'))->format('d/m/Y H:i');
    }

    /** Hora de recolha em hora local (BR-07), ou null em pedidos anteriores ao CR-01. */
    public function horaRecolhaLocal(): ?string
    {
        return $this->data_hora_recolha?->timezone(config('mobiassiste.fuso_local'))->format('H:i');
    }

    /** Hora da viagem: a recolha (BR-07) ou, se não existir, a consulta. */
    public function horaViagem(): \Carbon\CarbonImmutable
    {
        return $this->data_hora_recolha ?? $this->data_hora_consulta;
    }

    /** Origem da hora de recolha (CR-01): calculada, antecipada pelo requerente ou manual (sem localização). */
    public function rotuloOrigemRecolha(): ?string
    {
        return match ($this->recolha_origem) {
            'calculada' => 'calculada automaticamente',
            'antecipada' => 'antecipada pelo requerente',
            'manual' => 'indicada à mão (morada sem localização)',
            default => null,
        };
    }

    /** Nº de pedidos da série de consultas recorrentes (BR-08). */
    public function totalSerie(): int
    {
        return $this->serie_id ? self::where('serie_id', $this->serie_id)->count() : 1;
    }

    public function rotuloPeriodicidade(): ?string
    {
        return $this->periodicidade ? config('mobiassiste.periodicidades')[$this->periodicidade] ?? $this->periodicidade : null;
    }
}
