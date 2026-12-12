<?php

namespace App\Modules\FrotaParceiros\Services;

use App\Modules\FrotaParceiros\Models\PeriodoViatura;
use App\Modules\FrotaParceiros\Models\ViaturaAdaptada;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/** UC-06 Gerir Disponibilidade da Frota de Parceiros. */
class FrotaService
{
    /** @return Collection<int, ViaturaAdaptada> */
    public function catalogo(): Collection
    {
        return ViaturaAdaptada::with('periodos')->where('ativa', true)->orderBy('parceiro')->get();
    }

    /**
     * UC-06.S1 passo 2: define um período de disponibilidade (dia, hora de início e de fim, em hora local).
     */
    public function definirDisponibilidade(ViaturaAdaptada $viatura, array $dados): PeriodoViatura
    {
        [$inicio, $fim] = $this->intervalo($dados);

        return PeriodoViatura::create([
            'viatura_id' => $viatura->id, 'tipo' => PeriodoViatura::DISPONIVEL, 'inicio' => $inicio, 'fim' => $fim,
        ]);
    }

    /** A viatura tem disponibilidade definida que cobre todo o intervalo? */
    public function estaDisponivel(ViaturaAdaptada $viatura, DateTimeInterface $inicio, DateTimeInterface $fim): bool
    {
        return PeriodoViatura::where('viatura_id', $viatura->id)
            ->where('tipo', PeriodoViatura::DISPONIVEL)
            ->where('inicio', '<=', $inicio)
            ->where('fim', '>=', $fim)
            ->exists();
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} início e fim em UTC */
    protected function intervalo(array $dados): array
    {
        $v = Validator::make($dados, [
            'data' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fim' => ['required', 'date_format:H:i'],
        ], ['required' => 'Este campo é obrigatório.'])->validate();

        if ($v['hora_fim'] <= $v['hora_inicio']) {
            throw ValidationException::withMessages(['hora_fim' => 'A hora de fim tem de ser posterior à hora de início.']);
        }

        $fuso = config('mobiassiste.fuso_local');

        return [
            CarbonImmutable::createFromFormat('Y-m-d H:i', "{$v['data']} {$v['hora_inicio']}", $fuso)->utc(),
            CarbonImmutable::createFromFormat('Y-m-d H:i', "{$v['data']} {$v['hora_fim']}", $fuso)->utc(),
        ];
    }
}
