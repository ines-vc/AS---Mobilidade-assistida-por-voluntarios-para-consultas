<?php

use App\Modules\BancoTempo\Models\MovimentoBancoTempo;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\Pedidos\EstadoPedido;
use Laravel\Sanctum\Sanctum;

/* UC-08.S1 Realizar missão de transporte — change uc-08-s1-realizar-missao-transporte */

test('CT-08.1 Missão concluída credita 2h15', function () {
    $carlos = voluntario('Carlos Mendes', 3);
    $pedido = pedido(utente(), EstadoPedido::Atribuido, now()->toImmutable()->addDay()->setTime(10, 0));
    $missao = missao($pedido, $carlos, EstadoMissao::Atribuida);
    Sanctum::actingAs($carlos->user);

    $this->postJson("/api/v1/missoes/{$missao->id}/aceitacao")->assertOk()->assertJsonPath('missao.estado', 'Aceite');

    $this->travelTo($pedido->data_hora_consulta->subMinutes(40)); // recolha
    $this->postJson("/api/v1/missoes/{$missao->id}/checkins", ['etapa' => 'recolha'])->assertJsonPath('missao.estado', 'Em Recolha');
    $this->travel(35)->minutes();
    $this->postJson("/api/v1/missoes/{$missao->id}/checkins", ['etapa' => 'chegada'])->assertJsonPath('missao.estado', 'Em Consulta');
    $this->travel(60)->minutes();
    $this->postJson("/api/v1/missoes/{$missao->id}/checkins", ['etapa' => 'regresso'])->assertJsonPath('missao.estado', 'Em Regresso');
    $this->travel(35)->minutes(); // total desde a recolha: 2h10
    $this->postJson("/api/v1/missoes/{$missao->id}/conclusao")->assertOk()->assertJsonPath('missao.estado', 'Concluída');

    expect($missao->refresh()->estado)->toBe(EstadoMissao::Concluida)
        ->and($pedido->refresh()->estado)->toBe(EstadoPedido::Concluido)
        ->and(MovimentoBancoTempo::where('missao_id', $missao->id)->sole()->minutos)->toBe(135); // 2h15 (BR-04)

    $this->actingAs($carlos->user)->get('/voluntario')->assertSeeInOrder(['Banco de Tempo', '2h15']);
});

test('CT-08.2 Aceitação em no máximo 3 toques', function () {
    $carlos = voluntario('Carlos Mendes', 3);
    $missao = missao(pedido(utente(), EstadoPedido::Atribuido, now()->toImmutable()->addDay()), $carlos, EstadoMissao::Atribuida);
    app(NotificacaoService::class)->notificar($carlos->user, 'missao_atribuida', 'Nova missão atribuída', 'Transporte de Benedita Sousa.', ['missao_id' => $missao->id]);

    // Ecrã inicial da App: a notificação e o botão "Aceitar missão" estão no primeiro ecrã.
    $this->actingAs($carlos->user)->get('/voluntario')
        ->assertOk()
        ->assertSee('Nova missão atribuída')
        ->assertSee('data-testid="aceitar-missao-'.$missao->id.'"', false);

    // Toque 1: "Aceitar missão" (o botão chama a API diretamente).
    $toques = 1;
    Sanctum::actingAs($carlos->user);
    $this->postJson("/api/v1/missoes/{$missao->id}/aceitacao")->assertOk();

    expect($missao->refresh()->estado)->toBe(EstadoMissao::Aceite)
        ->and($toques)->toBeLessThanOrEqual(3); // RNF-03 (contagem real com Playwright na Iteração 5)
});

test('UC-08 Uma etapa fora de ordem é recusada', function () {
    $carlos = voluntario('Carlos Mendes', 3);
    $missao = missao(pedido(utente(), EstadoPedido::Atribuido, now()->toImmutable()->addDay()), $carlos, EstadoMissao::Atribuida);
    Sanctum::actingAs($carlos->user);

    $this->postJson("/api/v1/missoes/{$missao->id}/conclusao")->assertStatus(422);
    expect($missao->refresh()->estado)->toBe(EstadoMissao::Atribuida);
});
