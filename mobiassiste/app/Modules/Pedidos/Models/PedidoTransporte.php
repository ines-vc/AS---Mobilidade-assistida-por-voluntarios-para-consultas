<?php

namespace App\Modules\Pedidos\Models;

use App\Models\User;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Perfis\Models\Utente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PedidoTransporte extends Model
{
    protected $table = 'pedidos_transporte';

    protected $fillable = [
        'utente_id', 'unidade_saude_id', 'numero_consulta', 'data_hora_consulta', 'ponto_recolha',
        'recolha_latitude', 'recolha_longitude', 'condicionantes', 'canal', 'criado_por', 'estado',
        'motivo_cancelamento', 'cancelamento_tardio', 'cancelado_em',
    ];

    protected function casts(): array
    {
        return [
            'data_hora_consulta' => 'immutable_datetime',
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

    public function dataHoraLocal(): string
    {
        return $this->data_hora_consulta->timezone(config('mobiassiste.fuso_local'))->format('d/m/Y H:i');
    }
}
