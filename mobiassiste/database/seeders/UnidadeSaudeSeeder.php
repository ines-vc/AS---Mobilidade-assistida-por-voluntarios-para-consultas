<?php

namespace Database\Seeders;

use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use Illuminate\Database\Seeder;

/** Dados de referência usados nos casos de teste da SRS (ex.: CT-01.1, CT-11.1 — Hospital de Aveiro). */
class UnidadeSaudeSeeder extends Seeder
{
    public function run(): void
    {
        UnidadeSaude::updateOrCreate(
            ['nome' => 'Hospital de Aveiro'],
            ['morada' => 'Av. Artur Ravara, 3810-164 Aveiro', 'latitude' => 40.634830, 'longitude' => -8.656430,
             'segredo_b2b' => 'segredo-demo-hospital-aveiro'],
        );
        UnidadeSaude::updateOrCreate(
            ['nome' => 'Centro de Saúde de Ílhavo'],
            ['morada' => 'Rua Ferreira Gordo, 3830-197 Ílhavo', 'latitude' => 40.600830, 'longitude' => -8.668990,
             'segredo_b2b' => 'segredo-demo-cs-ilhavo'],
        );
    }
}
