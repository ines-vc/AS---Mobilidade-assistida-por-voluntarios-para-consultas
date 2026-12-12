<?php

use App\Modules\FrotaParceiros\Services\FrotaService;
use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Notificacoes\Models\Notificacao;
use App\Modules\Pedidos\EstadoPedido;
use Carbon\CarbonImmutable;

/*
| UC-05.S2 Viatura adaptada de parceiro (A1) e revisão do UC-05.S1 pela BR-10 (issue MOBI-03)
| — change uc-05-s2-viatura-adaptada
*/

function consultaLocal(int $dias, string $hora): CarbonImmutable
{
    [$h, $m] = explode(':', $hora);

    return now()->toImmutable()->setTimezone('Europe/Lisbon')->addDays($dias)->setTime((int) $h, (int) $m)->utc();
}

function disponibilizar($viatura, CarbonImmutable $dia): void
{
    app(FrotaService::class)->definirDisponibilidade($viatura, [
        'data' => $dia->timezone('Europe/Lisbon')->format('Y-m-d'), 'hora_inicio' => '08:00', 'hora_fim' => '18:00',
    ]);
}

test('CT-05.4 Mobilidade severa vai na carrinha adaptada a 8 km e não no carro a 1 km', function () {
    $consulta = consultaLocal(3, '10:30');
    $pedido = pedido(utente('Gervásio Silva', 'severa'), EstadoPedido::PendenteTriagem, $consulta, '48213', $consulta->subMinutes(45));
    voluntario('Carlos Mendes', 1, 'proprio');
    $carrinha = carrinhaAveiro(); // 8 km
    disponibilizar($carrinha, $consulta);
    $gestor = utilizador(Perfil::GestorIpss);

    $this->actingAs($gestor)->followingRedirects()->post('/portal/matching')
        ->assertSee('atribuído a Carrinha adaptada AA-11-22 (Câmara Municipal de Aveiro)');

    $missao = Missao::sole();
    expect($missao->viatura_id)->toBe($carrinha->id)
        ->and($missao->voluntario_id)->toBeNull()
        ->and($missao->distancia_km)->toEqualWithDelta(8.0, 0.05)
        ->and($pedido->refresh()->estado)->toBe(EstadoPedido::Atribuido)
        ->and(Notificacao::where('user_id', $gestor->id)->where('tipo', 'viatura_reservada')->exists())->toBeTrue();
});

test('CT-05.5 Dois pedidos sobrepostos e uma só carrinha', function () {
    $c1 = consultaLocal(3, '10:30');
    $c2 = consultaLocal(3, '11:00');
    $primeiro = pedido(utente('Gervásio Silva', 'severa'), EstadoPedido::PendenteTriagem, $c1, '1', $c1->subMinutes(45));  // recolha 09:45
    $segundo = pedido(utente('Albertina Costa', 'severa'), EstadoPedido::PendenteTriagem, $c2, '2', $c2->subMinutes(45)); // recolha 10:15
    disponibilizar(carrinhaAveiro(), $c1);

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect($primeiro->refresh()->estado)->toBe(EstadoPedido::Atribuido)
        ->and($segundo->refresh()->estado)->toBe(EstadoPedido::PendenteTriagem)
        ->and(Missao::count())->toBe(1);
});

test('CT-05.6 Desempate pelo voluntário com menos missões nos últimos 30 dias', function () {
    $carlos = voluntario('Carlos Mendes', 3);
    $sofia = voluntario('Sofia Martins', 3);
    foreach ([[$carlos, 4], [$sofia, 1]] as [$v, $n]) {
        for ($i = 1; $i <= $n; $i++) {
            $antigo = pedido(utente("Antigo {$v->nome} {$i}"), EstadoPedido::Concluido, now()->toImmutable()->subDays(5 + $i), "9{$i}");
            missao($antigo, $v, EstadoMissao::Concluida)->update(['concluida_em' => now()->subDays(5 + $i)]);
        }
    }
    $consulta = consultaLocal(3, '10:30');
    $pedido = pedido(utente('Benedita Sousa'), EstadoPedido::PendenteTriagem, $consulta, '48213', $consulta->subMinutes(45));

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect(Missao::where('pedido_id', $pedido->id)->sole()->voluntario_id)->toBe($sofia->id);
});

test('CT-05.7 Janela reservada até à consulta + 2 h exclui o voluntário', function () {
    $carlos = voluntario('Carlos Mendes', 3);
    $rui = voluntario('Rui Almeida', 12);
    $c1 = consultaLocal(3, '10:30');
    missao(pedido(utente('Maria Ferreira'), EstadoPedido::Atribuido, $c1, '1', $c1->subMinutes(45)), $carlos, EstadoMissao::Aceite); // reservado 09:45–12:30
    $c2 = consultaLocal(3, '12:45');
    $novo = pedido(utente('Benedita Sousa'), EstadoPedido::PendenteTriagem, $c2, '2', $c2->subMinutes(45)); // recolha 12:00

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect(Missao::where('pedido_id', $novo->id)->sole()->voluntario_id)->toBe($rui->id);
});

test('UC-05 Fora da janela reservada o voluntário volta a ser elegível', function () {
    $carlos = voluntario('Carlos Mendes', 3);
    voluntario('Rui Almeida', 12);
    $c1 = consultaLocal(3, '10:30');
    missao(pedido(utente('Maria Ferreira'), EstadoPedido::Atribuido, $c1, '1', $c1->subMinutes(45)), $carlos, EstadoMissao::Aceite);
    $c2 = consultaLocal(3, '13:30');
    $novo = pedido(utente('Benedita Sousa'), EstadoPedido::PendenteTriagem, $c2, '2', $c2->subMinutes(45)); // recolha 12:45 > 12:30

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect(Missao::where('pedido_id', $novo->id)->sole()->voluntario_id)->toBe($carlos->id);
});
