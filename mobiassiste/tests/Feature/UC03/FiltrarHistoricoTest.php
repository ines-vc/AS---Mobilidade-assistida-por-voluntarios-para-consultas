<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Pedidos\EstadoPedido;

/* UC-03.S2 Filtrar e histórico vazio (A1 + E1) — change uc-03-s2-filtrar-historico */

test('CT-03.2 Filtrar por Concluído lista 3 pedidos', function () {
    $utente = utente('Maria Ferreira');
    pedido($utente, EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(10), '1');
    pedido($utente, EstadoPedido::Atribuido, now()->toImmutable()->addDays(6), '2');
    foreach ([30, 20, 10] as $i => $dias) {
        pedido($utente, EstadoPedido::Concluido, now()->toImmutable()->subDays($dias), "3{$i}");
    }

    $resposta = $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->get("/portal/utentes/{$utente->id}/pedidos?estado=".urlencode('Concluído'))
        ->assertOk();

    expect(substr_count($resposta->getContent(), 'data-testid="pedido-'))->toBe(3)
        ->and(substr_count($resposta->getContent(), '>Concluído</span>'))->toBe(3);
});

test('CT-03.3 Utente sem pedidos vê a mensagem', function () {
    $novo = utente('Utente Novo');

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->get("/portal/utentes/{$novo->id}/pedidos")
        ->assertOk()
        ->assertSee('data-testid="pedidos-vazio"', false)
        ->assertSee('Não existem pedidos registados');
});
