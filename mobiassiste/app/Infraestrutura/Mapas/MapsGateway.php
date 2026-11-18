<?php

namespace App\Infraestrutura\Mapas;

/** Adaptador para o serviço de mapas (ADR-005). Implementações: SimuladorMaps; GoogleMapsGateway (futuro). */
interface MapsGateway
{
    public function distanciaKm(float $latOrigem, float $lngOrigem, float $latDestino, float $lngDestino): float;

    public function urlRota(float $latOrigem, float $lngOrigem, float $latDestino, float $lngDestino): string;
}
