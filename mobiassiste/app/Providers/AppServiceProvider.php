<?php

namespace App\Providers;

use App\Infraestrutura\Mapas\MapsGateway;
use App\Infraestrutura\Mapas\SimuladorMaps;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ADR-005: a implementação do adaptador é escolhida por configuração.
        $this->app->singleton(MapsGateway::class, fn () => match (config('mobiassiste.mapas')) {
            default => new SimuladorMaps,
        });
    }

    public function boot(): void
    {
        //
    }
}
