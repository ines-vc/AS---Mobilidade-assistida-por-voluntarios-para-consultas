<?php

namespace App\Modules\IdentidadeAcesso;

enum Perfil: string
{
    case TecnicoSocial = 'tecnico_social';
    case OperadorIpss = 'operador_ipss';
    case GestorIpss = 'gestor_ipss';
    case Voluntario = 'voluntario';

    public function rotulo(): string
    {
        return match ($this) {
            self::TecnicoSocial => 'Técnico Social',
            self::OperadorIpss => 'Operador da IPSS',
            self::GestorIpss => 'Gestor da IPSS',
            self::Voluntario => 'Condutor Voluntário',
        };
    }
}
