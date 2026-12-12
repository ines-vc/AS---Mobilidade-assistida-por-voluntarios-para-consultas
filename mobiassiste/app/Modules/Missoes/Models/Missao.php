<?php

namespace App\Modules\Missoes\Models;

use App\Modules\FrotaParceiros\Models\ViaturaAdaptada;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Missao extends Model
{
    protected $table = 'missoes';

    protected $fillable = [
        'pedido_id', 'voluntario_id', 'viatura_id', 'estado', 'distancia_km', 'atribuida_em', 'aceite_em', 'recolha_em',
        'chegada_em', 'fim_consulta_em', 'alerta_regresso_em', 'regresso_em', 'concluida_em', 'cancelada_em',
    ];

    protected function casts(): array
    {
        return [
            'estado' => EstadoMissao::class,
            'distancia_km' => 'float',
            'atribuida_em' => 'immutable_datetime',
            'aceite_em' => 'immutable_datetime',
            'recolha_em' => 'immutable_datetime',
            'chegada_em' => 'immutable_datetime',
            'fim_consulta_em' => 'immutable_datetime',
            'alerta_regresso_em' => 'immutable_datetime',
            'regresso_em' => 'immutable_datetime',
            'concluida_em' => 'immutable_datetime',
            'cancelada_em' => 'immutable_datetime',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(PedidoTransporte::class, 'pedido_id');
    }

    public function voluntario(): BelongsTo
    {
        return $this->belongsTo(Voluntario::class);
    }

    /** Viatura adaptada de parceiro (UC-05.S2), em alternativa ao voluntário. */
    public function viatura(): BelongsTo
    {
        return $this->belongsTo(ViaturaAdaptada::class, 'viatura_id');
    }

    /** Nome do recurso que faz a missão: voluntário ou viatura adaptada. */
    public function recursoNome(): string
    {
        return $this->voluntario?->nome ?? $this->viatura?->nome() ?? '—';
    }
}
