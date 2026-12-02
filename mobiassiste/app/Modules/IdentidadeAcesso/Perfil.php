<?php

namespace App\Modules\IdentidadeAcesso;

enum Perfil: string
{
    case TecnicoSocial = 'tecnico_social';
    case OperadorIpss = 'operador_ipss';
    case GestorIpss = 'gestor_ipss';
    case Voluntario = 'voluntario';
    case Utente = 'utente';       // UC-15.S2
    case Familiar = 'familiar';   // UC-15.S1

    public function rotulo(): string
    {
        return match ($this) {
            self::TecnicoSocial => 'Técnico Social',
            self::OperadorIpss => 'Operador da IPSS',
            self::GestorIpss => 'Gestor da IPSS',
            self::Voluntario => 'Condutor Voluntário',
            self::Utente => 'Utente',
            self::Familiar => 'Familiar / Cuidador',
        };
    }

    /** Área da aplicação para onde o perfil é encaminhado após o login (ADR-004). */
    public function areaInicial(): string
    {
        return match ($this) {
            self::Voluntario => '/voluntario',
            self::Utente, self::Familiar => '/utente',
            default => '/portal',
        };
    }
}
