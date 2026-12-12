<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;

/* UC-04.S2 Cancelamento tardio (E1) — change uc-04-s2-cancelamento-tardio; alterado pelo CR-01 (BR-07) */

test('CT-04.2 Cancelamento a 1 hora da viagem é tardio', function () {
    $gestor = utilizador(Perfil::GestorIpss);
    $carlos = voluntario('Carlos Mendes', 3);
    // CR-01: a viagem é a recolha (daqui a 1 h); a consulta é daqui a 2 h e, sozinha, não tornaria o cancelamento tardio
    $pedido = pedido(utente(), EstadoPedido::Atribuido, now()->toImmutable()->addHours(2), '48213', now()->toImmutable()->addHour());
    missao($pedido, $carlos, EstadoMissao::Aceite);

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->followingRedirects()
        ->post("/portal/pedidos/{$pedido->id}/cancelamento")
        ->assertSee('data-testid="cancelamento-tardio"', false);

    $pedido->refresh();
    expect($pedido->estado)->toBe(EstadoPedido::Cancelado)
        ->and($pedido->cancelamento_tardio)->toBeTrue()
        ->and(Notificacao::where('user_id', $carlos->user_id)->where('tipo', 'missao_cancelada_tardia')->exists())->toBeTrue()
        ->and(Notificacao::where('user_id', $gestor->id)->where('tipo', 'cancelamento_tardio')->exists())->toBeTrue();
});
