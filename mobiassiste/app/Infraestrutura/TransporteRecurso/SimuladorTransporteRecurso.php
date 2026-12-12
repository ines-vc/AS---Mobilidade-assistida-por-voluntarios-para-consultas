<?php

namespace App\Infraestrutura\TransporteRecurso;

use App\Modules\Pedidos\Models\PedidoTransporte;

/**
 * Simulador do operador Táxi/TVDE (ADR-005): aceita sempre o serviço à tarifa convencionada.
 * A recusa por falta de carros (UC-07.S2) fica para um incremento seguinte.
 */
class SimuladorTransporteRecurso implements TransporteRecursoGateway
{
    public const OPERADOR = 'Táxis Aveiro';

    public const TARIFA_CONVENCIONADA_EUR = 15.0;

    public function solicitar(PedidoTransporte $pedido): array
    {
        return [
            'aceite' => true,
            'operador' => self::OPERADOR,
            'referencia' => sprintf('TX-%06d', $pedido->id),
            'motorista' => 'António Pereira',
            'matricula' => 'TX-00-01',
            'tarifa_eur' => self::TARIFA_CONVENCIONADA_EUR,
        ];
    }
}
