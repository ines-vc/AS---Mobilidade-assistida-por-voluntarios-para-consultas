<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Carbon\CarbonImmutable;

/* UC-01.S5 Consultas recorrentes (CR-02, BR-08) — change uc-01-s5-pedido-recorrente */

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-12-02 09:00', 'Europe/Lisbon')));

function dadosRecorrente(string $primeira, string $periodicidade, string $ate): array
{
    return [
        ...dadosPedido(utente('Benedita Sousa'), CarbonImmutable::parse("{$primeira} 10:30", 'Europe/Lisbon'), '48213'),
        'recorrente' => '1', 'periodicidade' => $periodicidade, 'data_fim' => $ate,
    ];
}

/** @return list<string> datas locais (Y-m-d) dos pedidos registados */
function datasRegistadas(): array
{
    return PedidoTransporte::orderBy('data_hora_consulta')->get()
        ->map(fn ($p) => $p->data_hora_consulta->timezone('Europe/Lisbon')->format('Y-m-d'))->all();
}

test('CT-01.8 Recorrência semanal cria 4 pedidos', function () {
    $dados = dadosRecorrente('2027-01-04', 'semanal', '2027-01-25');
    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    $this->post('/portal/pedidos/resumo', $dados)->assertOk()->assertSee('data-testid="total-ocorrencias">4<', false);
    $this->followingRedirects()->post('/portal/pedidos', $dados)->assertOk()->assertSee('Semanal até 25/01/2027 (4 pedidos)');

    $pedidos = PedidoTransporte::all();
    expect(datasRegistadas())->toBe(['2027-01-04', '2027-01-11', '2027-01-18', '2027-01-25'])
        ->and($pedidos->pluck('estado')->unique()->all())->toBe([EstadoPedido::PendenteTriagem])
        ->and($pedidos->map->horaRecolhaLocal()->unique()->all())->toBe(['10:10']) // CR-01: calculada em cada ocorrência
        ->and($pedidos->pluck('recolha_origem')->unique()->all())->toBe(['calculada'])
        ->and($pedidos->pluck('unidade_saude_id')->unique())->toHaveCount(1)
        ->and($pedidos->pluck('serie_id')->unique())->toHaveCount(1)
        ->and($pedidos->map(fn ($p) => $p->data_hora_consulta->timezone('Europe/Lisbon')->format('H:i'))->unique()->all())->toBe(['10:30']);
});

test('CT-01.9 Recorrência mensal cria 6 pedidos', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', dadosRecorrente('2027-01-15', 'mensal', '2027-06-15'))
        ->assertRedirect();

    expect(datasRegistadas())->toBe(['2027-01-15', '2027-02-15', '2027-03-15', '2027-04-15', '2027-05-15', '2027-06-15']);
});

test('CT-01.10 Data-limite anterior à primeira consulta é recusada', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', dadosRecorrente('2027-01-04', 'quinzenal', '2026-12-28'))
        ->assertSessionHasErrors(['data_fim' => 'A data-limite tem de ser igual ou posterior à primeira consulta.']);

    expect(PedidoTransporte::count())->toBe(0);
});

test('UC-01 Recorrência mensal no dia 31 usa o último dia dos meses mais curtos', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post('/portal/pedidos', dadosRecorrente('2027-01-31', 'mensal', '2027-04-30'))
        ->assertRedirect();

    expect(datasRegistadas())->toBe(['2027-01-31', '2027-02-28', '2027-03-31', '2027-04-30']);
});
