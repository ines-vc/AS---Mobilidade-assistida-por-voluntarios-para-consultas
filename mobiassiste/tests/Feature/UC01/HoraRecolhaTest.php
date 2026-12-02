<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Pedidos\Models\PedidoTransporte;

/* UC-01.S4 Hora de recolha (CR-01, BR-07) — change uc-01-s4-hora-recolha */

test('CT-01.6 Recolha às 09:45 fica registada', function () {
    $benedita = utente('Benedita Sousa');
    $dados = dadosPedido($benedita, now()->toImmutable()->addDays(5)->setTimezone('Europe/Lisbon')->setTime(10, 30), '48213', '09:45');
    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    $this->post('/portal/pedidos/resumo', $dados)
        ->assertOk()
        ->assertSeeInOrder(['Hora de recolha', '09:45']);

    $this->followingRedirects()->post('/portal/pedidos', $dados)
        ->assertOk()
        ->assertSee('data-testid="hora-recolha-pedido">09:45<', false);

    expect(PedidoTransporte::sole()->horaRecolhaLocal())->toBe('09:45');
});

test('CT-01.7 Recolha depois da consulta é recusada', function () {
    $dados = dadosPedido(utente(), now()->toImmutable()->addDays(5)->setTimezone('Europe/Lisbon')->setTime(10, 30), '48213', '11:00');

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', $dados)
        ->assertSessionHasErrors(['hora_recolha' => 'A hora de recolha tem de ser anterior à hora da consulta.']);

    expect(PedidoTransporte::count())->toBe(0);
});
