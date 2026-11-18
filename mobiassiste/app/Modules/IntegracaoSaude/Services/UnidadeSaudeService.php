<?php

namespace App\Modules\IntegracaoSaude\Services;

use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use Illuminate\Support\Collection;

/**
 * Serviço público do módulo Integração Saúde (E5 2.3): os outros módulos e a UI
 * usam este serviço e não acedem diretamente à tabela unidades_saude.
 */
class UnidadeSaudeService
{
    /** @return Collection<int, UnidadeSaude> */
    public function listar(): Collection
    {
        return UnidadeSaude::query()->orderBy('nome')->get();
    }
}
