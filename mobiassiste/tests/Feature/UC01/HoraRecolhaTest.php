<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;

/*
| CR-01 Hora de recolha (BR-07) — changes cr-01-hora-recolha e cr-01-calculo-recolha.
| A Benedita mora a 0,7 km do Hospital de Aveiro: 5 min de viagem (30 km/h, por excesso a 5 min) + 15 min de margem.
*/

function consulta1030(): \Carbon\CarbonImmutable
{
    return now()->toImmutable()->setTimezone('Europe/Lisbon')->addDays(5)->setTime(10, 30);
}

test('CT-01.11 Hora de recolha calculada automaticamente', function () {
    $dados = dadosPedido(utente('Benedita Sousa'), consulta1030(), '48213');
    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    $this->post('/portal/pedidos/resumo', $dados)
        ->assertOk()
        ->assertSee('data-testid="resumo-hora-recolha">10:10<', false)
        ->assertSee('0,7 km, 5 min de viagem + 15 min de margem');

    $this->followingRedirects()->post('/portal/pedidos', $dados)
        ->assertSee('data-testid="hora-recolha-pedido">10:10<', false)
        ->assertSee('calculada automaticamente');

    expect(PedidoTransporte::sole())
        ->horaRecolhaLocal()->toBe('10:10')
        ->recolha_origem->toBe('calculada');
});

test('CT-01.6 Recolha às 09:45 fica registada', function () {
    $dados = dadosPedido(utente('Benedita Sousa'), consulta1030(), '48213', '09:45');
    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    $this->post('/portal/pedidos/resumo', $dados)
        ->assertOk()
        ->assertSee('data-testid="resumo-hora-recolha">09:45<', false)
        ->assertSee('antecipada (a calculada era 10:10)');

    $this->followingRedirects()->post('/portal/pedidos', $dados)
        ->assertSee('data-testid="hora-recolha-pedido">09:45<', false);

    expect(PedidoTransporte::sole())
        ->horaRecolhaLocal()->toBe('09:45')
        ->recolha_origem->toBe('antecipada');
});

test('CT-01.7 Recolha depois da consulta é recusada', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', dadosPedido(utente(), consulta1030(), '48213', '11:00'))
        ->assertSessionHasErrors(['hora_recolha' => 'A hora de recolha não pode ser depois das 10:10 (hora calculada para chegar 15 min antes da consulta).']);

    expect(PedidoTransporte::count())->toBe(0);
});

test('UC-01 Recolha entre a calculada e a consulta também é recusada', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', dadosPedido(utente(), consulta1030(), '48213', '10:15'))
        ->assertSessionHasErrors('hora_recolha');

    expect(PedidoTransporte::count())->toBe(0);
});

test('CT-01.12 Morada sem localização fica sob validação da IPSS', function () {
    $albano = utente('Albano Rocha', 'ligeira', ['latitude' => null, 'longitude' => null]);
    $gestor = utilizador(Perfil::GestorIpss);
    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    // Sem hora: não dá para calcular
    $this->post('/portal/pedidos', dadosPedido($albano, consulta1030()))
        ->assertSessionHasErrors(['hora_recolha' => 'A morada de recolha não tem localização: indique a hora de recolha.']);

    // Com hora indicada à mão: fica sob validação, com o motivo
    $this->followingRedirects()->post('/portal/pedidos', dadosPedido($albano, consulta1030(), '48213', '09:45'))
        ->assertSee('data-testid="motivo-validacao">Recolha sem cálculo automático (morada sem localização)<', false);

    expect(PedidoTransporte::sole())
        ->estado->toBe(EstadoPedido::SobValidacao)
        ->recolha_origem->toBe('manual')
        ->horaRecolhaLocal()->toBe('09:45')
        ->and(Notificacao::where('user_id', $gestor->id)->where('tipo', 'validacao_urgente')->value('mensagem'))
        ->toContain('Recolha sem cálculo automático');
});
