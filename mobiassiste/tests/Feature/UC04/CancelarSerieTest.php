<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Carbon\CarbonImmutable;

/* UC-04 Cancelar uma ocorrência ou a série (CR-01) — change cr-01-calculo-recolha */

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-12-02 09:00', 'Europe/Lisbon'));
    $this->actingAs(utilizador(Perfil::TecnicoSocial));
    $this->post('/portal/pedidos', [
        ...dadosPedido(utente('Benedita Sousa'), CarbonImmutable::parse('2027-01-04 10:30', 'Europe/Lisbon')),
        'recorrente' => '1', 'periodicidade' => 'semanal', 'data_fim' => '2027-01-25',
    ]);
    $this->serie = PedidoTransporte::orderBy('data_hora_consulta')->get(); // 04, 11, 18 e 25/01
});

test('CT-04.3 Cancelar esta e as seguintes de uma série', function () {
    $this->followingRedirects()
        ->post("/portal/pedidos/{$this->serie[1]->id}/cancelamento", ['ambito' => 'seguintes', 'motivo' => 'fim do tratamento'])
        ->assertSee('Cancelados 3 pedidos da série (este e os seguintes).');

    expect($this->serie->map(fn ($p) => $p->refresh()->estado)->all())->toBe([
        EstadoPedido::PendenteTriagem, EstadoPedido::Cancelado, EstadoPedido::Cancelado, EstadoPedido::Cancelado,
    ]);
});

test('UC-04 Numa série, "só esta" cancela apenas a ocorrência', function () {
    $this->post("/portal/pedidos/{$this->serie[1]->id}/cancelamento", ['ambito' => 'esta']);

    expect($this->serie->map(fn ($p) => $p->refresh()->estado)->all())->toBe([
        EstadoPedido::PendenteTriagem, EstadoPedido::Cancelado, EstadoPedido::PendenteTriagem, EstadoPedido::PendenteTriagem,
    ]);
});
