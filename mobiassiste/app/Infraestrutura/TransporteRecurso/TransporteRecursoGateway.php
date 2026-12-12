<?php

namespace App\Infraestrutura\TransporteRecurso;

use App\Modules\Pedidos\Models\PedidoTransporte;

/** Adaptador para os operadores Táxi/TVDE parceiros (ADR-005, UC-07). */
interface TransporteRecursoGateway
{
    /**
     * Pede o serviço ao operador parceiro.
     *
     * @return array{aceite: bool, operador: string, referencia: ?string, motorista: ?string, matricula: ?string, tarifa_eur: ?float}
     */
    public function solicitar(PedidoTransporte $pedido): array;
}
