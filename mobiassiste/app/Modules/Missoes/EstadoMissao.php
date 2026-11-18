<?php

namespace App\Modules\Missoes;

enum EstadoMissao: string
{
    case Atribuida = 'Atribuída';
    case Aceite = 'Aceite';
    case EmRecolha = 'Em Recolha';
    case EmConsulta = 'Em Consulta';
    case EmRegresso = 'Em Regresso';
    case Concluida = 'Concluída';
    case Cancelada = 'Cancelada';

    /** @return list<self> missões que ocupam o voluntário */
    public static function ativos(): array
    {
        return [self::Atribuida, self::Aceite, self::EmRecolha, self::EmConsulta, self::EmRegresso];
    }
}
