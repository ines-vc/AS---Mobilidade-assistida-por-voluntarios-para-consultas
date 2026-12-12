<?php

use App\Modules\FrotaParceiros\Models\PeriodoViatura;
use App\Modules\FrotaParceiros\Services\FrotaService;
use App\Modules\IdentidadeAcesso\Perfil;
use Carbon\CarbonImmutable;

/* UC-06.S2 Manutenção e conflitos de horário (A1 + E1) — change uc-06-s2-bloqueio-conflitos */

beforeEach(function () {
    $this->carrinha = carrinhaAveiro();
    app(FrotaService::class)->definirDisponibilidade($this->carrinha, ['data' => '2027-01-15', 'hora_inicio' => '08:00', 'hora_fim' => '18:00']);
    $this->actingAs(utilizador(Perfil::GestorIpss));
});

test('CT-06.2 Manutenção torna a carrinha indisponível nesse dia', function () {
    $this->followingRedirects()
        ->post("/portal/frota/{$this->carrinha->id}/bloqueios", ['data' => '2027-01-15', 'motivo' => 'revisão anual'])
        ->assertOk()
        ->assertSee('15/01/2027 (dia inteiro)</span> —', false);

    $as1030 = CarbonImmutable::parse('2027-01-15 10:30', 'Europe/Lisbon');
    expect(app(FrotaService::class)->estado($this->carrinha, $as1030))->toBe('Em manutenção')
        ->and(app(FrotaService::class)->estaDisponivel($this->carrinha, $as1030, $as1030->addHours(2)))->toBeFalse();

    $this->get('/portal/frota?verificar_data=2027-01-15&verificar_hora=10:30')
        ->assertSee('data-testid="verificacao-AA-11-22">Em manutenção<', false);
});

test('CT-06.3 Disponibilidade sobreposta é recusada com o conflito', function () {
    $this->post("/portal/frota/{$this->carrinha->id}/disponibilidades", ['data' => '2027-01-15', 'hora_inicio' => '12:00', 'hora_fim' => '20:00'])
        ->assertSessionHasErrors(['hora_inicio' => 'Conflito de horários com a disponibilidade 15/01/2027 08:00–18:00.']);

    expect(PeriodoViatura::where('tipo', PeriodoViatura::DISPONIVEL)->count())->toBe(1);
});

test('UC-06 Disponibilidade noutro dia não entra em conflito', function () {
    $this->post("/portal/frota/{$this->carrinha->id}/disponibilidades", ['data' => '2027-01-16', 'hora_inicio' => '12:00', 'hora_fim' => '20:00'])
        ->assertSessionHasNoErrors();

    expect(PeriodoViatura::where('tipo', PeriodoViatura::DISPONIVEL)->count())->toBe(2);
});
