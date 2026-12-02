<?php

namespace App\Models;

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Perfis\Models\Ipss;
use App\Modules\Perfis\Models\Utente;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'perfil', 'ipss_id', 'utente_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'perfil' => Perfil::class,
        ];
    }

    public function ipss(): BelongsTo
    {
        return $this->belongsTo(Ipss::class);
    }

    /** Ficha do utente, quando a conta é do próprio utente (UC-15.S2). */
    public function utente(): BelongsTo
    {
        return $this->belongsTo(Utente::class);
    }

    /** Utentes a cargo do familiar/cuidador (UC-15.S1, BR-09). */
    public function utentesACargo(): BelongsToMany
    {
        return $this->belongsToMany(Utente::class, 'familiar_utente')->withTimestamps();
    }

    public function voluntario(): HasOne
    {
        return $this->hasOne(Voluntario::class);
    }

    public function temPerfil(Perfil ...$perfis): bool
    {
        return in_array($this->perfil, $perfis, true);
    }
}
