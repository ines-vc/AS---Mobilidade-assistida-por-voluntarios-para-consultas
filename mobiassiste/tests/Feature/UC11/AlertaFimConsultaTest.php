<?php

use App\Modules\IntegracaoSaude\Models\EventoB2B;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;
use Laravel\Sanctum\Sanctum;

/* UC-11.S1 Alerta B2B de fim de consulta — change uc-11-s1-alerta-b2b-fim-consulta */

function missaoEmConsulta48213(): array
{
    $carlos = voluntario('Carlos Mendes', 3);
    $pedido = pedido(utente('Benedita Sousa'), EstadoPedido::Atribuido, now()->toImmutable()->subMinutes(30), '48213');
    $missao = missao($pedido, $carlos, EstadoMissao::EmConsulta); // voluntário libertado durante a consulta

    return [$carlos, $missao];
}

function eventoFimConsulta(string $numero = '48213'): array
{
    return ['id_evento' => uniqid('evt-'), 'tipo' => 'fim_consulta', 'numero_consulta' => $numero, 'ocorrido_em' => now()->toIso8601String()];
}

test('CT-11.1 Fim de consulta notifica o voluntário com a rota de regresso', function () {
    [$carlos, $missao] = missaoEmConsulta48213();

    enviarEventoB2B(hospitalAveiro(), eventoFimConsulta('48213'))
        ->assertStatus(202)
        ->assertJsonPath('missao_id', $missao->id);

    $notificacao = Notificacao::where('user_id', $carlos->user_id)->where('tipo', 'fim_consulta')->sole();
    expect($notificacao->dados['url_rota'])->toStartWith('https://www.google.com/maps/dir/')
        ->and($missao->refresh()->fim_consulta_em)->not->toBeNull()  // carimbos temporais (BR-05)
        ->and($missao->alerta_regresso_em)->not->toBeNull()
        ->and(EventoB2B::where('missao_id', $missao->id)->exists())->toBeTrue();

    $this->actingAs($carlos->user)->get('/voluntario')
        ->assertSee('Fim de consulta')
        ->assertSee('data-testid="rota-regresso"', false);
});

test('CT-11.2 Notificação chega à App em menos de 3 segundos', function () {
    [$carlos] = missaoEmConsulta48213();
    Sanctum::actingAs($carlos->user);
    $desde = now()->subSecond()->toIso8601String();

    $inicio = hrtime(true);
    enviarEventoB2B(hospitalAveiro(), eventoFimConsulta('48213'))->assertStatus(202);
    $notificacoes = $this->getJson('/api/v1/notificacoes?desde='.urlencode($desde))->assertOk()->json('notificacoes');
    $segundos = (hrtime(true) - $inicio) / 1e9;

    expect(collect($notificacoes)->pluck('tipo'))->toContain('fim_consulta')
        // RNF-04: processamento + leitura < 3 s; o polling da App (1 s, ADR-006) mantém o total abaixo de 3 s
        ->and($segundos + 1.0)->toBeLessThan(3.0);
});

test('UC-11 Evento com assinatura inválida é recusado sem alterar a missão', function () {
    [$carlos, $missao] = missaoEmConsulta48213();

    enviarEventoB2B(hospitalAveiro(), eventoFimConsulta('48213'), assinatura: 'assinatura-falsa')->assertStatus(401);

    expect($missao->refresh()->fim_consulta_em)->toBeNull()
        ->and(Notificacao::where('user_id', $carlos->user_id)->exists())->toBeFalse();
});

test('UC-11 Notificação criada no mesmo segundo do último polling é entregue', function () {
    [$carlos] = missaoEmConsulta48213();
    Sanctum::actingAs($carlos->user);
    $this->travelTo(now()->startOfSecond()->addMilliseconds(100));
    enviarEventoB2B(hospitalAveiro(), eventoFimConsulta('48213'))->assertStatus(202);

    // O polling anterior terminou 500 ms depois, ainda no mesmo segundo
    $desde = now()->addMilliseconds(500)->toIso8601ZuluString('millisecond');
    $notificacoes = $this->getJson('/api/v1/notificacoes?desde='.urlencode($desde))->json('notificacoes');

    expect(collect($notificacoes)->pluck('tipo'))->toContain('fim_consulta');
});
