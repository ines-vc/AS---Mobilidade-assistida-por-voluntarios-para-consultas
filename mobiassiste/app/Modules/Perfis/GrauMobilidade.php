<?php

namespace App\Modules\Perfis;

enum GrauMobilidade: string
{
    case Ligeira = 'ligeira';
    case Moderada = 'moderada';
    case Severa = 'severa';

    /** BR-02 (decisão do grupo, 2026-11-18): só a mobilidade severa exige viatura adaptada. */
    public function exigeViaturaAdaptada(): bool
    {
        return $this === self::Severa;
    }

    public function rotulo(): string
    {
        return ucfirst($this->value);
    }
}
