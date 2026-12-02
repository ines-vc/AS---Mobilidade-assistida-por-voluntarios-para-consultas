<?php

use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;

/* UC-15.S1 Área do familiar/cuidador (CR-03, BR-09) — change uc-15-s1-area-familiar */

test('CT-15.1 Familiar pede transporte para a utente associada', function () {
    $benedita = utente('Benedita Sousa');
    $joana = familiar('Joana Sousa', $benedita);
    $dados = dadosPedido($benedita, now()->toImmutable()->addDays(5));
    $this->actingAs($joana);

    $this->get('/utente')->assertOk()->assertSee('Benedita Sousa');
    $this->get("/utente/u/{$benedita->id}/pedidos/novo")->assertOk()->assertSee('data-testid="form-pedido"', false);
    $this->post("/utente/u/{$benedita->id}/pedidos/resumo", $dados)->assertOk()->assertSee('data-testid="resumo-pedido"', false);
    $this->followingRedirects()->post("/utente/u/{$benedita->id}/pedidos", $dados)
        ->assertOk()
        ->assertSee('Pedido registado com sucesso')
        ->assertSeeInOrder(['Pedido feito por', 'Joana Sousa']);

    $pedido = PedidoTransporte::sole();
    expect($pedido->estado)->toBe(EstadoPedido::PendenteTriagem)
        ->and($pedido->utente_id)->toBe($benedita->id)
        ->and($pedido->criado_por)->toBe($joana->id)
        ->and($pedido->canal)->toBe('app');
});

test('CT-15.2 Familiar não acede a utente não associado', function () {
    $joana = familiar('Joana Sousa', utente('Benedita Sousa'));
    $gervasio = utente('Gervásio Silva', 'moderada');
    $this->actingAs($joana);

    $this->get("/utente/u/{$gervasio->id}")->assertForbidden();
    $this->get('/utente')->assertDontSee('Gervásio Silva');
    // Nem através do formulário, trocando o utente_id
    $this->post("/utente/u/{$gervasio->id}/pedidos", dadosPedido($gervasio, now()->toImmutable()->addDays(5)))->assertForbidden();
    expect(PedidoTransporte::count())->toBe(0);
});

test('CT-15.3 Familiar atualiza o perfil da utente', function () {
    $benedita = utente('Benedita Sousa', 'ligeira');

    $this->actingAs(familiar('Joana Sousa', $benedita))
        ->put("/utente/u/{$benedita->id}/perfil", [
            'grau_mobilidade' => 'ligeira', 'condicionantes' => 'usa andarilho', 'morada_recolha' => $benedita->morada_recolha,
        ])
        ->assertRedirect("/utente/u/{$benedita->id}");

    expect($benedita->refresh()->condicionantes)->toBe('usa andarilho');
});

test('UC-15 Familiar não entra no Portal nem na App do Voluntário', function () {
    $this->actingAs(familiar('Joana Sousa', utente()));

    $this->get('/portal')->assertForbidden();
    $this->get('/voluntario')->assertForbidden();
});
