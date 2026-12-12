<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;

/* UC-01.S1 Solicitar Transporte Assistido — change uc-01-s1-solicitar-transporte */

test('CT-01.1 Agendamento válido fica Pendente de Triagem', function () {
    $this->travelTo(now()->setTime(9, 0));
    $tecnico = utilizador(Perfil::TecnicoSocial);
    $benedita = utente('Benedita Sousa');
    $dados = dadosPedido($benedita, now()->toImmutable()->addDays(5)->setTime(10, 30), '48213');

    $this->actingAs($tecnico)->get("/portal/pedidos/novo?utente={$benedita->id}")->assertOk()->assertSee('Benedita Sousa');

    // Passos 3 e 4: preenche e vê o resumo
    $this->post('/portal/pedidos/resumo', $dados)
        ->assertOk()
        ->assertSee('Resumo do pedido')
        ->assertSee('Hospital de Aveiro')
        ->assertSee('48213');

    // Passos 5 e 6: confirma o resumo
    $resposta = $this->followingRedirects()->post('/portal/pedidos', $dados);

    $pedido = PedidoTransporte::sole();
    expect($pedido->estado)->toBe(EstadoPedido::PendenteTriagem)
        ->and($pedido->utente_id)->toBe($benedita->id)
        ->and($pedido->numero_consulta)->toBe('48213')
        ->and($pedido->horaRecolhaLocal())->toBe('10:10') // CR-01: 10:30 − 15 min − 5 min de viagem (0,7 km)
        ->and($pedido->recolha_origem)->toBe('calculada')
        ->and($pedido->unidadeSaude->nome)->toBe('Hospital de Aveiro');

    $resposta->assertOk()
        ->assertSee('data-testid="confirmacao-pedido"', false)
        ->assertSee('Pedido registado com sucesso')
        ->assertSee('Pendente de Triagem');
    expect(Notificacao::where('user_id', $tecnico->id)->where('tipo', 'pedido_registado')->exists())->toBeTrue();
});

test('CT-01.2 Confirmação em menos de 2 segundos', function () {
    $tecnico = utilizador(Perfil::TecnicoSocial);
    $dados = dadosPedido(utente(), now()->toImmutable()->addDays(5));

    $inicio = hrtime(true);
    $resposta = $this->actingAs($tecnico)->followingRedirects()->post('/portal/pedidos', $dados);
    $segundos = (hrtime(true) - $inicio) / 1e9;

    $resposta->assertOk()->assertSee('Pedido registado com sucesso');
    expect($segundos)->toBeLessThan(2.0); // RNF-02
});
