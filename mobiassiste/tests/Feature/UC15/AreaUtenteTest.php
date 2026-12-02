<?php

use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;

/* UC-15.S2 Área do utente (CR-03, BR-09) — change uc-15-s2-area-utente */

test('CT-15.4 Utente pede transporte para si', function () {
    $benedita = utente('Benedita Sousa');
    $conta = contaUtente($benedita);
    $this->actingAs($conta);

    $this->get('/utente')->assertRedirect("/utente/u/{$benedita->id}");
    $this->followingRedirects()
        ->post("/utente/u/{$benedita->id}/pedidos", dadosPedido($benedita, now()->toImmutable()->addDays(5)))
        ->assertOk()
        ->assertSee('Pedido registado com sucesso');

    $pedido = PedidoTransporte::sole();
    expect($pedido->estado)->toBe(EstadoPedido::PendenteTriagem)
        ->and($pedido->utente_id)->toBe($benedita->id)
        ->and($pedido->criado_por)->toBe($conta->id);
});

test('CT-15.5 Utente vê só os seus pedidos e cancela um', function () {
    $benedita = utente('Benedita Sousa');
    $gervasio = utente('Gervásio Silva', 'moderada');
    $p1 = pedido($benedita, EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(4), '1');
    pedido($benedita, EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(8), '2');
    $doGervasio = pedido($gervasio, EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(6), '3');
    $this->actingAs(contaUtente($benedita));

    $painel = $this->get("/utente/u/{$benedita->id}")->assertOk();
    expect(substr_count($painel->getContent(), 'data-testid="pedido-'))->toBe(2);
    $painel->assertDontSee('data-testid="pedido-'.$doGervasio->id.'"', false);

    $this->get("/utente/u/{$gervasio->id}")->assertForbidden();
    $this->followingRedirects()->post("/utente/u/{$benedita->id}/pedidos/{$p1->id}/cancelamento")
        ->assertOk()
        ->assertSee('data-testid="estado-pedido">Cancelado<', false);

    expect($p1->refresh()->estado)->toBe(EstadoPedido::Cancelado)
        ->and($doGervasio->refresh()->estado)->toBe(EstadoPedido::PendenteTriagem);
});
