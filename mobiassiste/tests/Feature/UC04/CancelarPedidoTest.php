<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Services\MissaoService;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;

/* UC-04.S1 Cancelar pedido — change uc-04-s1-cancelar-pedido */

test('CT-04.1 Cancelamento liberta o voluntário', function () {
    $carlos = voluntario('Carlos Mendes', 3);
    $viagem = now()->toImmutable()->addDays(2);
    $pedido = pedido(utente(), EstadoPedido::Atribuido, $viagem);
    $missao = missao($pedido, $carlos, EstadoMissao::Atribuida);
    $missoes = app(MissaoService::class);
    expect($missoes->ocupadoNoHorario($carlos, $viagem))->toBeTrue();

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->post("/portal/pedidos/{$pedido->id}/cancelamento", ['motivo' => 'consulta desmarcada'])
        ->assertRedirect("/portal/pedidos/{$pedido->id}");

    $pedido->refresh();
    expect($pedido->estado)->toBe(EstadoPedido::Cancelado)
        ->and($pedido->motivo_cancelamento)->toBe('consulta desmarcada')
        ->and($pedido->cancelamento_tardio)->toBeFalse()
        ->and($missao->refresh()->estado)->toBe(EstadoMissao::Cancelada)
        ->and(Notificacao::where('user_id', $carlos->user_id)->where('tipo', 'missao_cancelada')->exists())->toBeTrue()
        ->and($missoes->ocupadoNoHorario($carlos, $viagem))->toBeFalse(); // volta a estar disponível
});
