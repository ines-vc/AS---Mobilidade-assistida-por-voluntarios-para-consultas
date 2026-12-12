<?php

namespace App\Modules\FrotaParceiros\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Carrinha adaptada (rampa/elevador) de um parceiro — Município, IPSS ou Bombeiros (UC-06). */
class ViaturaAdaptada extends Model
{
    protected $table = 'viaturas_adaptadas';

    protected $fillable = ['parceiro', 'matricula', 'descricao', 'latitude', 'longitude', 'ativa'];

    protected function casts(): array
    {
        return ['latitude' => 'float', 'longitude' => 'float', 'ativa' => 'boolean'];
    }

    public function periodos(): HasMany
    {
        return $this->hasMany(PeriodoViatura::class, 'viatura_id')->orderBy('inicio');
    }

    public function nome(): string
    {
        return "{$this->descricao} {$this->matricula} ({$this->parceiro})";
    }
}
