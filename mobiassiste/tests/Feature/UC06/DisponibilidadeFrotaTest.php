<?php

use App\Modules\FrotaParceiros\Models\PeriodoViatura;
use App\Modules\FrotaParceiros\Models\ViaturaAdaptada;
use App\Modules\FrotaParceiros\Services\FrotaService;
use App\Modules\IdentidadeAcesso\Perfil;
use Carbon\CarbonImmutable;

/* UC-06.S1 Disponibilidade da frota de parceiros — change uc-06-s1-disponibilidade-frota */

function carrinhaAveiro(): ViaturaAdaptada
{
    return ViaturaAdaptada::firstOrCreate(['matricula' => 'AA-11-22'], [
        'parceiro' => 'Câmara Municipal de Aveiro', 'descricao' => 'Carrinha adaptada',
        'latitude' => RECOLHA_LAT - 8 / KM_POR_GRAU_LAT, 'longitude' => RECOLHA_LNG,
    ]);
}

test('CT-06.1 Disponibilidade da carrinha fica no calendário', function () {
    $carrinha = carrinhaAveiro();

    $this->actingAs(utilizador(Perfil::GestorIpss))
        ->followingRedirects()
        ->post("/portal/frota/{$carrinha->id}/disponibilidades", ['data' => '2027-01-15', 'hora_inicio' => '08:00', 'hora_fim' => '18:00'])
        ->assertOk()
        ->assertSee('Disponibilidade registada: AA-11-22, 15/01/2027 08:00–18:00.')
        ->assertSee('15/01/2027 08:00–18:00</span> —', false);

    $periodo = PeriodoViatura::sole();
    expect($periodo->tipo)->toBe(PeriodoViatura::DISPONIVEL)
        ->and(app(FrotaService::class)->estaDisponivel($carrinha,
            CarbonImmutable::parse('2027-01-15 09:45', 'Europe/Lisbon'), CarbonImmutable::parse('2027-01-15 12:30', 'Europe/Lisbon')))->toBeTrue();
});

test('UC-06 Só o Gestor da IPSS gere a frota', function () {
    $carrinha = carrinhaAveiro();

    $this->actingAs(utilizador(Perfil::TecnicoSocial))->get('/portal/frota')->assertForbidden();
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post("/portal/frota/{$carrinha->id}/disponibilidades", ['data' => '2027-01-15', 'hora_inicio' => '08:00', 'hora_fim' => '18:00'])
        ->assertForbidden();
    expect(PeriodoViatura::count())->toBe(0);
});
