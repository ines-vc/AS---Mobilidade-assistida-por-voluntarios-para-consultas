<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;

/* UC-01.S3 Antecedência mínima (E1, BR-01) — change uc-01-s3-antecedencia-minima */

beforeEach(fn () => $this->travelTo(now()->setTime(8, 0)));

test('CT-01.4 Consulta daqui a 10 horas fica Sob Validação da IPSS', function () {
    $gestor = utilizador(Perfil::GestorIpss);

    $resposta = $this->actingAs(utilizador(Perfil::TecnicoSocial))->followingRedirects()
        ->post('/portal/pedidos', dadosPedido(utente(), now()->toImmutable()->addHours(10)));

    expect(PedidoTransporte::sole()->estado)->toBe(EstadoPedido::SobValidacao);
    $resposta->assertSee('data-testid="alerta-validacao-urgente"', false)->assertSee('Validação manual urgente');
    expect(Notificacao::where('user_id', $gestor->id)->where('tipo', 'validacao_urgente')->count())->toBe(1);
});

test('CT-01.5 Consulta daqui a 25 horas fica Pendente de Triagem', function () {
    $gestor = utilizador(Perfil::GestorIpss);

    $resposta = $this->actingAs(utilizador(Perfil::TecnicoSocial))->followingRedirects()
        ->post('/portal/pedidos', dadosPedido(utente(), now()->toImmutable()->addHours(25)));

    expect(PedidoTransporte::sole()->estado)->toBe(EstadoPedido::PendenteTriagem);
    $resposta->assertDontSee('data-testid="alerta-validacao-urgente"', false);
    expect(Notificacao::where('user_id', $gestor->id)->where('tipo', 'validacao_urgente')->exists())->toBeFalse();
});
