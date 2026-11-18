<?php

namespace App\Modules\IntegracaoSaude\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Unidade de saúde parceira (hospital ou centro de saúde), destino dos pedidos
 * de transporte (UC-01) e origem dos eventos B2B (UC-11).
 */
class UnidadeSaude extends Model
{
    protected $table = 'unidades_saude';

    protected $fillable = ['nome', 'morada', 'latitude', 'longitude', 'segredo_b2b'];

    protected $hidden = ['segredo_b2b'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'segredo_b2b' => 'encrypted', // ADR-007
        ];
    }
}
