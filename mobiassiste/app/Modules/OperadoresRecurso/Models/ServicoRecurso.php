<?php

namespace App\Modules\OperadoresRecurso\Models;

use Illuminate\Database\Eloquent\Model;

/** Serviço contratado a um operador Táxi/TVDE para um pedido (UC-07). */
class ServicoRecurso extends Model
{
    public const ACEITE = 'aceite';

    public const CANCELADO = 'cancelado';

    protected $table = 'servicos_recurso';

    protected $fillable = ['pedido_id', 'operador', 'referencia', 'motorista', 'matricula', 'tarifa_eur', 'estado', 'aceite_em'];

    protected function casts(): array
    {
        return ['tarifa_eur' => 'float', 'aceite_em' => 'immutable_datetime'];
    }

    public function descricao(): string
    {
        return "{$this->operador} — motorista {$this->motorista} ({$this->matricula})";
    }
}
