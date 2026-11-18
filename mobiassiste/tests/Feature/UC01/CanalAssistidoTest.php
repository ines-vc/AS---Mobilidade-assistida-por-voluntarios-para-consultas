<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;

/* UC-01.S2 Canal assistido (A1) — change uc-01-s2-canal-assistido */

test('CT-01.3 Operador regista pedido em nome da utente', function () {
    $operador = utilizador(Perfil::OperadorIpss, 'Paulo Matos');
    $benedita = utente('Benedita Sousa');

    $resposta = $this->actingAs($operador)->followingRedirects()
        ->post('/portal/pedidos', dadosPedido($benedita, now()->toImmutable()->addDays(5)));

    $pedido = PedidoTransporte::sole();
    expect($pedido->estado)->toBe(EstadoPedido::PendenteTriagem)
        ->and($pedido->utente_id)->toBe($benedita->id)
        ->and($pedido->canal)->toBe('assistido')
        ->and($pedido->criado_por)->toBe($operador->id);

    $resposta->assertOk()
        ->assertSeeInOrder(['Canal', 'Assistido (telefone)'])
        ->assertSeeInOrder(['Registado por', 'Paulo Matos']);
});
