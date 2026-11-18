<?php

namespace App\Modules\Missoes\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voluntario extends Model
{
    protected $table = 'voluntarios';

    protected $fillable = ['user_id', 'nome', 'autorizado', 'disponivel', 'tipo_veiculo', 'latitude', 'longitude'];

    protected function casts(): array
    {
        return [
            'autorizado' => 'boolean',
            'disponivel' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function missoes(): HasMany
    {
        return $this->hasMany(Missao::class);
    }

    public function temViaturaAdaptada(): bool
    {
        return $this->tipo_veiculo === 'adaptado';
    }
}
