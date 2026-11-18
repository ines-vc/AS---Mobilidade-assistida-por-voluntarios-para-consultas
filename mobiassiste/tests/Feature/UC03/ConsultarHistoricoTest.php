<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Pedidos\EstadoPedido;

/* UC-03.S1 Consultar histórico e estado — change uc-03-s1-consultar-historico */

test('CT-03.1 Histórico lista os 5 pedidos e mostra o detalhe', function () {
    $utente = utente('Maria Ferreira');
    $carlos = voluntario('Carlos Mendes', 3);
    pedido($utente, EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(10), '1');
    $atribuido = pedido($utente, EstadoPedido::Atribuido, now()->toImmutable()->addDays(6)->setTime(14, 0), '2');
    missao($atribuido, $carlos, EstadoMissao::Atribuida);
    foreach ([30, 20, 10] as $i => $dias) {
        pedido($utente, EstadoPedido::Concluido, now()->toImmutable()->subDays($dias), "3{$i}");
    }

    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    $historico = $this->get("/portal/utentes/{$utente->id}/pedidos")->assertOk();
    expect(substr_count($historico->getContent(), 'data-testid="pedido-'))->toBe(5);
    $historico->assertSee('Pendente de Triagem')->assertSee('Atribuído')->assertSee('Concluído');

    $this->get("/portal/pedidos/{$atribuido->id}")
        ->assertOk()
        ->assertSeeInOrder(['Estado', 'Atribuído'])
        ->assertSeeInOrder(['Horário', $atribuido->dataHoraLocal()])
        ->assertSeeInOrder(['Voluntário', 'Carlos Mendes']);
});
