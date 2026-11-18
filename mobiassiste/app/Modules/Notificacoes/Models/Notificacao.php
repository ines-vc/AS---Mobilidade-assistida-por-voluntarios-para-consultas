<?php

namespace App\Modules\Notificacoes\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacao extends Model
{
    protected $table = 'notificacoes';

    protected $fillable = ['user_id', 'tipo', 'titulo', 'mensagem', 'dados', 'lida_em'];

    protected function casts(): array
    {
        return [
            'dados' => 'array',
            'lida_em' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
        ];
    }
}
