<?php

namespace App\Modules\BancoTempo\Models;

use Illuminate\Database\Eloquent\Model;

class MovimentoBancoTempo extends Model
{
    protected $table = 'movimentos_banco_tempo';

    protected $fillable = ['voluntario_id', 'missao_id', 'minutos', 'descricao'];

    protected $casts = ['minutos' => 'integer'];
}
