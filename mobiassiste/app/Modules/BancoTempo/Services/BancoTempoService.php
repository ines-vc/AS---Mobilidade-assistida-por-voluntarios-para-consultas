<?php

namespace App\Modules\BancoTempo\Services;

use App\Modules\BancoTempo\Models\MovimentoBancoTempo;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;

/** Banco de Tempo do voluntário (BR-04). */
class BancoTempoService
{
    public const BLOCO_MINUTOS = 15;

    /** BR-04: arredonda por excesso a blocos de 15 minutos (ex.: 130 min → 135 min). */
    public static function minutosCreditados(int $minutosServico): int
    {
        return (int) (ceil($minutosServico / self::BLOCO_MINUTOS) * self::BLOCO_MINUTOS);
    }

    /**
     * Credita a missão concluída. Tempo de serviço = do check-in de recolha à conclusão
     * (decisão do grupo, 2026-11-18). Idempotente: um movimento por missão.
     */
    public function creditarMissao(Missao $missao): MovimentoBancoTempo
    {
        $minutosServico = (int) $missao->recolha_em->diffInMinutes($missao->concluida_em, true);

        return MovimentoBancoTempo::firstOrCreate(
            ['missao_id' => $missao->id],
            [
                'voluntario_id' => $missao->voluntario_id,
                'minutos' => self::minutosCreditados($minutosServico),
                'descricao' => "Missão #{$missao->id} concluída ({$minutosServico} min de serviço)",
            ],
        );
    }

    public function saldoMinutos(Voluntario $voluntario): int
    {
        return (int) MovimentoBancoTempo::where('voluntario_id', $voluntario->id)->sum('minutos');
    }

    public static function formatar(int $minutos): string
    {
        return sprintf('%dh%02d', intdiv($minutos, 60), $minutos % 60);
    }
}
