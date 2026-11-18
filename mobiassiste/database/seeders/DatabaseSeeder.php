<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Dados de demonstração com os valores dos casos de teste (SRS 3.6). */
    public function run(): void
    {
        $this->call([
            UnidadeSaudeSeeder::class,
            DemoSeeder::class,
        ]);
    }
}
