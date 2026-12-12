<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Pedidos\EstadoPedido;

/*
| Fronteiras da janela reservada (BR-10; perguntas do docente no SCRUM-31): verificações adicionais ao CT-05.7.
| Missão do Carlos com recolha 09:45 e consulta 10:30 → janela reservada 09:45–12:30.
*/

function missaoDoCarlos(EstadoMissao $estado): array
{
    $carlos = voluntario('Carlos Mendes', 3);
    voluntario('Rui Almeida', 12);
    $c1 = consultaLocal(3, '10:30');
    $m = missao(pedido(utente('Maria Ferreira'), EstadoPedido::Atribuido, $c1, '1', $c1->subMinutes(45)), $carlos, $estado);

    return [$carlos, $m];
}

function novoPedido(string $hora, int $minutosRecolha)
{
    $c = consultaLocal(3, $hora);

    return pedido(utente('Benedita Sousa'), EstadoPedido::PendenteTriagem, $c, '2', $c->subMinutes($minutosRecolha));
}

test('UC-05 Recolha exatamente no fim da janela anterior não é conflito', function () {
    [$carlos] = missaoDoCarlos(EstadoMissao::Aceite);
    $novo = novoPedido('13:15', 45); // recolha 12:30 = fim da janela 09:45–12:30

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect(Missao::where('pedido_id', $novo->id)->sole()->voluntario_id)->toBe($carlos->id);
});

test('UC-05 Recolha um minuto antes do fim da janela anterior é conflito', function () {
    [$carlos] = missaoDoCarlos(EstadoMissao::Aceite);
    $novo = novoPedido('13:14', 45); // recolha 12:29

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect(Missao::where('pedido_id', $novo->id)->sole()->voluntario_id)->not->toBe($carlos->id);
});

test('UC-05 Missão anterior já concluída liberta o voluntário dentro da janela', function () {
    [$carlos, $anterior] = missaoDoCarlos(EstadoMissao::Concluida);
    $novo = novoPedido('12:45', 45); // recolha 12:00, dentro da janela da missão anterior

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect(Missao::where('pedido_id', $novo->id)->sole()->voluntario_id)->toBe($carlos->id);
});

test('UC-05 Missão anterior cancelada liberta o voluntário', function () {
    [$carlos] = missaoDoCarlos(EstadoMissao::Cancelada);
    $novo = novoPedido('12:45', 45);

    $this->actingAs(utilizador(Perfil::GestorIpss))->post('/portal/matching');

    expect(Missao::where('pedido_id', $novo->id)->sole()->voluntario_id)->toBe($carlos->id);
});
