<?php

namespace App\Providers;

use App\Infraestrutura\Mapas\MapsGateway;
use App\Infraestrutura\Mapas\SimuladorMaps;
use App\Infraestrutura\TransporteRecurso\SimuladorTransporteRecurso;
use App\Infraestrutura\TransporteRecurso\TransporteRecursoGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ADR-005: a implementação do adaptador é escolhida por configuração.
        $this->app->singleton(MapsGateway::class, fn () => match (config('mobiassiste.mapas')) {
            default => new SimuladorMaps,
        });
        $this->app->singleton(TransporteRecursoGateway::class, fn () => match (config('mobiassiste.transporte_recurso')) {
            default => new SimuladorTransporteRecurso,
        });
    }

    public function boot(): void
    {
        //
    }
}
