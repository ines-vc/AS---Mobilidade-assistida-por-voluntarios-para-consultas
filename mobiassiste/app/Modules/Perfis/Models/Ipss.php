<?php

namespace App\Modules\Perfis\Models;

use Illuminate\Database\Eloquent\Model;

/** IPSS / ERPI / Centro de Dia; só as parceiras dão elegibilidade social (BR-03). */
class Ipss extends Model
{
    protected $table = 'ipss';

    protected $fillable = ['nome', 'parceira'];

    protected $casts = ['parceira' => 'boolean'];
}
