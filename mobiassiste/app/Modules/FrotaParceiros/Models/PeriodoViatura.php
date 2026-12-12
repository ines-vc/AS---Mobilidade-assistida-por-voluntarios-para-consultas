<?php

namespace App\Modules\FrotaParceiros\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Período do calendário de uma viatura: disponibilidade (UC-06.S1) ou bloqueio para manutenção (UC-06.S2). */
class PeriodoViatura extends Model
{
    public const DISPONIVEL = 'disponivel';

    public const MANUTENCAO = 'manutencao';

    protected $table = 'periodos_viatura';

    protected $fillable = ['viatura_id', 'tipo', 'inicio', 'fim', 'motivo'];

    protected function casts(): array
    {
        return ['inicio' => 'immutable_datetime', 'fim' => 'immutable_datetime'];
    }

    public function viatura(): BelongsTo
    {
        return $this->belongsTo(ViaturaAdaptada::class, 'viatura_id');
    }

    /** Ex.: "15/01/2027 08:00–18:00" em hora local. */
    public function rotulo(): string
    {
        $fuso = config('mobiassiste.fuso_local');
        $inicio = $this->inicio->timezone($fuso);
        if ($inicio->format('H:i') === '00:00' && $this->fim->timezone($fuso)->equalTo($inicio->addDay())) {
            return $inicio->format('d/m/Y').' (dia inteiro)';
        }

        return $this->inicio->timezone($fuso)->format('d/m/Y H:i').'–'.$this->fim->timezone($fuso)->format('H:i');
    }
}
