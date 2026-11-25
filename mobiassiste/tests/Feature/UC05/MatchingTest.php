<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;
use Laravel\Sanctum\Sanctum;

/* UC-05.S1 Calcular e atribuir voluntário — change uc-05-s1-calcular-atribuir-frota */

test('CT-05.1 Atribuição ao voluntário mais próximo', function () {
    $pedido = pedido(utente('Benedita Sousa', 'ligeira'), EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(3));
    $a3km = voluntario('Carlos Mendes', 3);
    voluntario('Rui Almeida', 12);

    $this->actingAs(utilizador(Perfil::GestorIpss))
        ->followingRedirects()
        ->post('/portal/matching')
        ->assertSee('atribuído a Carlos Mendes');

    $missao = Missao::sole();
    expect($missao->voluntario_id)->toBe($a3km->id)
        ->and($missao->distancia_km)->toEqualWithDelta(3.0, 0.05)
        ->and($pedido->refresh()->estado)->toBe(EstadoPedido::Atribuido)
        ->and(Notificacao::where('user_id', $a3km->user_id)->where('tipo', 'missao_atribuida')->exists())->toBeTrue();
});

test('CT-05.2 Cada atribuição em menos de 5 segundos', function () {
    $utente = utente();
    for ($dia = 1; $dia <= 100; $dia++) {
        pedido($utente, EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays($dia), (string) $dia);
    }
    voluntario('Carlos Mendes', 3);
    voluntario('Rui Almeida', 12);

    Sanctum::actingAs(utilizador(Perfil::GestorIpss));
    $atribuicoes = $this->postJson('/api/v1/matching/execucoes')->assertOk()->json('atribuicoes');

    expect($atribuicoes)->toHaveCount(100);
    foreach ($atribuicoes as $a) {
        expect($a['atribuido'])->toBeTrue()
            ->and($a['duracao_ms'])->toBeLessThan(5000); // RNF-01
    }
});

test('CT-05.3 Mobilidade severa não vai em veículo próprio', function () {
    $pedido = pedido(utente('Gervásio Silva', 'severa'), EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(3));
    voluntario('Carlos Mendes', 3, 'proprio');
    voluntario('Rui Almeida', 12, 'proprio');

    $this->actingAs(utilizador(Perfil::GestorIpss))
        ->followingRedirects()
        ->post('/portal/matching')
        ->assertSee('não atribuído');

    expect(Missao::count())->toBe(0)
        ->and($pedido->refresh()->estado)->toBe(EstadoPedido::PendenteTriagem);
});

test('UC-05 Voluntário ocupado na janela de 4 horas não recebe segunda missão', function () {
    $dataHora = now()->toImmutable()->addDays(3)->setTime(10, 0);
    $primeiro = pedido(utente('Benedita Sousa', 'ligeira'), EstadoPedido::PendenteTriagem, $dataHora, '48213');
    $segundo = pedido(utente('Maria Ferreira', 'ligeira'), EstadoPedido::PendenteTriagem, $dataHora->addHours(2), '48214');
    $carlos = voluntario('Carlos Mendes', 3);

    Sanctum::actingAs(utilizador(Perfil::GestorIpss));
    $atribuicoes = $this->postJson('/api/v1/matching/execucoes')->assertOk()->json('atribuicoes');

    expect($atribuicoes)->toHaveCount(2)
        ->and($atribuicoes[0]['atribuido'])->toBeTrue()
        ->and($atribuicoes[1]['atribuido'])->toBeFalse()
        ->and(Missao::where('voluntario_id', $carlos->id)->count())->toBe(1)
        ->and($primeiro->refresh()->estado)->toBe(EstadoPedido::Atribuido)
        ->and($segundo->refresh()->estado)->toBe(EstadoPedido::PendenteTriagem);
});
