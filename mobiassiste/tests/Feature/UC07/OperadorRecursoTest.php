<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\OperadoresRecurso\Models\ServicoRecurso;
use App\Modules\Pedidos\EstadoPedido;

/* UC-05.S3 (E1) e UC-07.S1 Reencaminhar para operador de recurso — change uc-05-s3-uc-07-s1-operador-recurso */

function pedidoSemRede(int $minutosAteRecolha, string $grau = 'ligeira')
{
    $recolha = now()->toImmutable()->addMinutes($minutosAteRecolha);

    return pedido(utente('Benedita Sousa', $grau), EstadoPedido::PendenteTriagem, $recolha->addMinutes(45), '48213', $recolha);
}

test('CT-05.8 Sem rede e recolha daqui a 1h30, o pedido segue para o operador', function () {
    $pedido = pedidoSemRede(90); // nenhum voluntário registado

    $this->actingAs(utilizador(Perfil::GestorIpss))->followingRedirects()->post('/portal/matching')
        ->assertSee('reencaminhado para Táxis Aveiro (operador de recurso)');

    expect($pedido->refresh()->estado)->toBe(EstadoPedido::Atribuido)
        ->and(ServicoRecurso::where('pedido_id', $pedido->id)->exists())->toBeTrue()
        ->and(Missao::count())->toBe(0);
});

test('CT-05.9 Sem rede e recolha daqui a 2 dias, o pedido fica pendente', function () {
    $pedido = pedidoSemRede(2 * 24 * 60);

    $this->actingAs(utilizador(Perfil::GestorIpss))->followingRedirects()->post('/portal/matching')
        ->assertSee('não atribuído');

    expect($pedido->refresh()->estado)->toBe(EstadoPedido::PendenteTriagem)
        ->and(ServicoRecurso::count())->toBe(0);
});

test('CT-07.1 Operador aceita: pedido atribuído com motorista, referência e tarifa', function () {
    $pedido = pedidoSemRede(90);
    $autor = $pedido->autor;

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    $servico = ServicoRecurso::where('pedido_id', $pedido->id)->sole();
    expect($servico->operador)->toBe('Táxis Aveiro')
        ->and($servico->motorista)->toBe('António Pereira')
        ->and($servico->referencia)->toBe(sprintf('TX-%06d', $pedido->id))
        ->and($servico->tarifa_eur)->toBe(15.0)
        ->and(Notificacao::where('user_id', $autor->id)->where('tipo', 'pedido_reencaminhado')->exists())->toBeTrue();

    $this->actingAs($autor)->get("/portal/pedidos/{$pedido->id}")
        ->assertSee('Táxis Aveiro — motorista António Pereira (TX-00-01)')
        ->assertSee(sprintf('TX-%06d', $pedido->id).' · tarifa 15,00 €');
});

test('UC-05 Mobilidade severa sem viatura adaptada não vai de táxi e o gestor é alertado', function () {
    $pedido = pedidoSemRede(90, 'severa');
    $gestor = utilizador(Perfil::GestorIpss);

    $this->actingAs($gestor)->post('/portal/matching');

    expect($pedido->refresh()->estado)->toBe(EstadoPedido::PendenteTriagem)
        ->and(ServicoRecurso::count())->toBe(0)
        ->and(Notificacao::where('user_id', $gestor->id)->where('tipo', 'sem_recurso')->exists())->toBeTrue();
});
