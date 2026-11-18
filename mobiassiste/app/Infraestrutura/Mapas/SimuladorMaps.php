<?php

namespace App\Infraestrutura\Mapas;

/**
 * Simulador do serviço de mapas (ADR-005): distância em linha reta (Haversine),
 * sem chamadas externas, o que torna os testes determinísticos e o matching rápido (RNF-01).
 */
class SimuladorMaps implements MapsGateway
{
    private const RAIO_TERRA_KM = 6371.0;

    public function distanciaKm(float $latOrigem, float $lngOrigem, float $latDestino, float $lngDestino): float
    {
        $dLat = deg2rad($latDestino - $latOrigem);
        $dLng = deg2rad($lngDestino - $lngOrigem);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($latOrigem)) * cos(deg2rad($latDestino)) * sin($dLng / 2) ** 2;

        return self::RAIO_TERRA_KM * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function urlRota(float $latOrigem, float $lngOrigem, float $latDestino, float $lngDestino): string
    {
        // Ligação de navegação aberta pela app de mapas do telemóvel (não é uma chamada à API).
        return sprintf(
            'https://www.google.com/maps/dir/?api=1&origin=%F,%F&destination=%F,%F&travelmode=driving',
            $latOrigem, $lngOrigem, $latDestino, $lngDestino,
        );
    }
}
