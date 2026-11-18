<?php

namespace App\Modules\Perfis\Models;

use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Perfis\GrauMobilidade;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Utente extends Model
{
    protected $table = 'utentes';

    protected $fillable = ['nome', 'ipss_id', 'grau_mobilidade', 'condicionantes', 'morada_recolha', 'latitude', 'longitude'];

    protected function casts(): array
    {
        return [
            'grau_mobilidade' => GrauMobilidade::class,
            'condicionantes' => 'encrypted',  // ADR-007
            'morada_recolha' => 'encrypted',  // ADR-007
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function ipss(): BelongsTo
    {
        return $this->belongsTo(Ipss::class);
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(PedidoTransporte::class);
    }

    /** BR-03: elegível se sinalizado por uma IPSS parceira. */
    public function elegivel(): bool
    {
        return $this->ipss !== null && $this->ipss->parceira;
    }
}
