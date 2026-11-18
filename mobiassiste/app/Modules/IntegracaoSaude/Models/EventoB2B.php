<?php

namespace App\Modules\IntegracaoSaude\Models;

use Illuminate\Database\Eloquent\Model;

class EventoB2B extends Model
{
    protected $table = 'eventos_b2b';

    protected $fillable = ['unidade_saude_id', 'id_evento', 'tipo', 'numero_consulta', 'ocorrido_em', 'missao_id'];

    protected $casts = ['ocorrido_em' => 'immutable_datetime'];
}
