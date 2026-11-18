<?php

namespace App\Modules\Pedidos;

enum EstadoPedido: string
{
    case PendenteTriagem = 'Pendente de Triagem';
    case SobValidacao = 'Sob Validação da IPSS';
    case Atribuido = 'Atribuído';
    case Concluido = 'Concluído';
    case Cancelado = 'Cancelado';

    /** UC-04: estados em que o pedido ainda pode ser cancelado. */
    public function cancelavel(): bool
    {
        return in_array($this, [self::PendenteTriagem, self::SobValidacao, self::Atribuido], true);
    }
}
