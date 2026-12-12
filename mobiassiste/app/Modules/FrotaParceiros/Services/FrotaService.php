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

        // UC-06.S2 E1: conflito com outra disponibilidade da mesma viatura
        $conflito = PeriodoViatura::where('viatura_id', $viatura->id)
            ->where('tipo', PeriodoViatura::DISPONIVEL)
            ->where('inicio', '<', $fim)
            ->where('fim', '>', $inicio)
            ->first();
        if ($conflito) {
            throw ValidationException::withMessages([
                'hora_inicio' => "Conflito de horários com a disponibilidade {$conflito->rotulo()}.",
            ]);
        }

        return PeriodoViatura::create([
            'viatura_id' => $viatura->id, 'tipo' => PeriodoViatura::DISPONIVEL, 'inicio' => $inicio, 'fim' => $fim,
        ]);
    }

    /**
     * UC-06.S2 A1: bloqueia a viatura para manutenção. Sem horas, o bloqueio ocupa o dia inteiro.
     */
    public function bloquearManutencao(ViaturaAdaptada $viatura, array $dados): PeriodoViatura
    {
        $diaInteiro = blank($dados['hora_inicio'] ?? null) && blank($dados['hora_fim'] ?? null);
        if ($diaInteiro) {
            $data = Validator::make($dados, ['data' => ['required', 'date_format:Y-m-d']], ['required' => 'Este campo é obrigatório.'])->validate()['data'];
            $inicio = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$data} 00:00", config('mobiassiste.fuso_local'));
            [$inicio, $fim] = [$inicio->utc(), $inicio->addDay()->utc()];
        } else {
            [$inicio, $fim] = $this->intervalo($dados);
        }

        return PeriodoViatura::create([
            'viatura_id' => $viatura->id, 'tipo' => PeriodoViatura::MANUTENCAO, 'inicio' => $inicio, 'fim' => $fim,
            'motivo' => $dados['motivo'] ?? null,
        ]);
    }

    /**
     * A viatura está disponível em todo o intervalo? Tem de haver uma disponibilidade que o cubra
     * e nenhum bloqueio de manutenção que se sobreponha (UC-06.S2).
     */
    public function estaDisponivel(ViaturaAdaptada $viatura, DateTimeInterface $inicio, DateTimeInterface $fim): bool
    {
        return $this->estado($viatura, $inicio, $fim) === 'Disponível';
    }

    /** "Disponível", "Em manutenção" ou "Sem disponibilidade" no intervalo. */
    public function estado(ViaturaAdaptada $viatura, DateTimeInterface $inicio, ?DateTimeInterface $fim = null): string
    {
        $fim ??= $inicio;
        $emManutencao = PeriodoViatura::where('viatura_id', $viatura->id)
            ->where('tipo', PeriodoViatura::MANUTENCAO)
            ->where('inicio', '<=', $fim)
            ->where('fim', '>', $inicio)
            ->exists();
        if ($emManutencao) {
            return 'Em manutenção';
        }

        $coberto = PeriodoViatura::where('viatura_id', $viatura->id)
            ->where('tipo', PeriodoViatura::DISPONIVEL)
            ->where('inicio', '<=', $inicio)
            ->where('fim', '>=', $fim)
            ->exists();

        return $coberto ? 'Disponível' : 'Sem disponibilidade';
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
