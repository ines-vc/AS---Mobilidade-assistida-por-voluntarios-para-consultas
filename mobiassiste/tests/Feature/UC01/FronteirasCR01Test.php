<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Carbon\CarbonImmutable;

/*
| Casos de fronteira do CR-01 (perguntas do promotor no SCRUM-43 e SCRUM-41): verificações adicionais
| às dos casos de teste da SRS. Benedita a 0,7 km do Hospital de Aveiro → recolha calculada = consulta − 20 min.
*/

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-12-02 09:00', 'Europe/Lisbon')));

function serie(string $primeira, string $hora, string $periodicidade, string $ate, ?string $recolha = null): array
{
    return [
        ...dadosPedido(utente('Benedita Sousa'), CarbonImmutable::parse("{$primeira} {$hora}", 'Europe/Lisbon'), '48213', $recolha),
        'recorrente' => '1', 'periodicidade' => $periodicidade, 'data_fim' => $ate,
    ];
}

test('UC-01 BR-01 é aplicada a cada ocorrência: só a primeira, a menos de 24 h, fica sob validação', function () {
    // Primeira consulta amanhã às 08:30 (23h30 de antecedência); as seguintes semanais têm mais de 24 h.
    $this->actingAs(utilizador(Perfil::TecnicoSocial))->post('/portal/pedidos', serie('2026-12-03', '08:30', 'semanal', '2026-12-17'));

    expect(PedidoTransporte::orderBy('data_hora_consulta')->pluck('estado')->all())->toBe([
        EstadoPedido::SobValidacao, EstadoPedido::PendenteTriagem, EstadoPedido::PendenteTriagem,
    ]);
});

test('UC-01 Série pedida pelo operador mantém o canal assistido e o autor em todas as ocorrências', function () {
    $operador = utilizador(Perfil::OperadorIpss, 'Paulo Matos');
    $this->actingAs($operador)->post('/portal/pedidos', serie('2027-01-04', '10:30', 'semanal', '2027-01-25'));

    $pedidos = PedidoTransporte::all();
    expect($pedidos)->toHaveCount(4)
        ->and($pedidos->pluck('canal')->unique()->all())->toBe(['assistido'])
        ->and($pedidos->pluck('criado_por')->unique()->all())->toBe([$operador->id]);
});

test('UC-01 Recolha indicada igual à calculada é aceite como calculada', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', dadosPedido(utente(), CarbonImmutable::parse('2027-01-04 10:30', 'Europe/Lisbon'), '48213', '10:10'))
        ->assertSessionHasNoErrors();

    expect(PedidoTransporte::sole())->horaRecolhaLocal()->toBe('10:10')->recolha_origem->toBe('calculada');
});

test('UC-01 Recolha um minuto depois da calculada é recusada', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', dadosPedido(utente(), CarbonImmutable::parse('2027-01-04 10:30', 'Europe/Lisbon'), '48213', '10:11'))
        ->assertSessionHasErrors('hora_recolha');

    expect(PedidoTransporte::count())->toBe(0);
});

test('UC-01 Data-limite igual à primeira consulta cria um só pedido', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))->post('/portal/pedidos', serie('2027-01-04', '10:30', 'semanal', '2027-01-04'));

    expect(PedidoTransporte::count())->toBe(1);
});

test('UC-01 Data-limite a mais de 12 meses é recusada; a exatamente 12 meses é aceite', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    $this->post('/portal/pedidos', serie('2027-01-04', '10:30', 'mensal', '2028-01-05'))
        ->assertSessionHasErrors(['data_fim' => 'A data-limite pode ser no máximo 12 meses depois da primeira consulta.']);
    expect(PedidoTransporte::count())->toBe(0);

    $this->post('/portal/pedidos', serie('2027-01-04', '10:30', 'mensal', '2028-01-04'))->assertSessionHasNoErrors();
    expect(PedidoTransporte::count())->toBe(13);
});
