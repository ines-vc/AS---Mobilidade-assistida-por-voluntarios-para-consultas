<?php

use App\Models\User;
use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\IntegracaoSaude\Services\EventoHospitalarService;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Perfis\Models\Ipss;
use App\Modules\Perfis\Models\Utente;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/*
| Testes de funcionalidade: BD SQLite em memória, reposta antes de cada teste (RT-1).
| Convenção: o nome de cada teste de scenario começa pelo ID do caso de teste da SRS (3.6),
| ex.: test('CT-01.1 Agendamento válido fica Pendente de Triagem', ...).
*/
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
| Dados de teste (valores da SRS 3.6)
*/
const RECOLHA_LAT = 40.640500;
const RECOLHA_LNG = -8.653800;
const KM_POR_GRAU_LAT = 111.195;

function ipssParceira(): Ipss
{
    return Ipss::firstOrCreate(['nome' => 'Lar São José (ERPI)'], ['parceira' => true]);
}

function utilizador(Perfil $perfil, ?string $nome = null): User
{
    return User::create([
        'name' => $nome ?? $perfil->rotulo(),
        'email' => uniqid($perfil->value).'@teste.pt',
        'password' => 'password',
        'perfil' => $perfil,
        'ipss_id' => in_array($perfil, [Perfil::Voluntario, Perfil::Utente, Perfil::Familiar], true) ? null : ipssParceira()->id,
    ]);
}

function hospitalAveiro(): UnidadeSaude
{
    return UnidadeSaude::firstOrCreate(['nome' => 'Hospital de Aveiro'], [
        'morada' => 'Av. Artur Ravara, Aveiro', 'latitude' => 40.634830, 'longitude' => -8.656430,
        'segredo_b2b' => 'segredo-teste',
    ]);
}

function utente(string $nome = 'Benedita Sousa', string $grau = 'ligeira', array $extra = []): Utente
{
    return Utente::create([
        'nome' => $nome, 'ipss_id' => ipssParceira()->id, 'grau_mobilidade' => $grau,
        'morada_recolha' => 'Rua do Lar São José, 12, Aveiro', 'latitude' => RECOLHA_LAT, 'longitude' => RECOLHA_LNG,
        ...$extra,
    ]);
}

/** Voluntário a $km para norte do ponto de recolha de referência. */
function voluntario(string $nome, float $km, string $veiculo = 'proprio'): Voluntario
{
    return Voluntario::create([
        'user_id' => utilizador(Perfil::Voluntario, $nome)->id, 'nome' => $nome, 'tipo_veiculo' => $veiculo,
        'latitude' => RECOLHA_LAT + $km / KM_POR_GRAU_LAT, 'longitude' => RECOLHA_LNG,
    ]);
}

function pedido(Utente $utente, EstadoPedido $estado, CarbonImmutable $consulta, string $numero = '48213', ?CarbonImmutable $recolha = null): PedidoTransporte
{
    return PedidoTransporte::create([
        'utente_id' => $utente->id, 'unidade_saude_id' => hospitalAveiro()->id, 'numero_consulta' => $numero,
        'data_hora_consulta' => $consulta, 'data_hora_recolha' => $recolha ?? $consulta->subMinutes(45), 'ponto_recolha' => $utente->morada_recolha,
        'recolha_latitude' => $utente->latitude, 'recolha_longitude' => $utente->longitude,
        'canal' => 'portal', 'criado_por' => utilizador(Perfil::TecnicoSocial)->id, 'estado' => $estado,
    ]);
}

function missao(PedidoTransporte $pedido, Voluntario $voluntario, EstadoMissao $estado): Missao
{
    return Missao::create([
        'pedido_id' => $pedido->id, 'voluntario_id' => $voluntario->id, 'estado' => $estado,
        'distancia_km' => 3, 'atribuida_em' => now(),
    ]);
}

/**
 * Dados do formulário de pedido (UC-01) com a consulta em hora local (Europe/Lisbon).
 * Hora de recolha (BR-07) por omissão 45 min antes da consulta, no mesmo dia.
 */
function dadosPedido(Utente $utente, CarbonImmutable $consulta, string $numero = '48213', ?string $horaRecolha = null): array
{
    $local = $consulta->timezone('Europe/Lisbon');
    $recolha = $local->subMinutes(45);

    return [
        'utente_id' => $utente->id, 'unidade_saude_id' => hospitalAveiro()->id,
        'data' => $local->format('Y-m-d'), 'hora' => $local->format('H:i'),
        'hora_recolha' => $horaRecolha ?? ($recolha->isSameDay($local) ? $recolha->format('H:i') : '00:00'),
        'numero_consulta' => $numero, 'ponto_recolha' => $utente->morada_recolha, 'condicionantes' => '',
        'recorrente' => '0',
    ];
}

/** Familiar/cuidador associado pela IPSS aos utentes indicados (UC-15.S1). */
function familiar(string $nome, Utente ...$utentes): User
{
    $user = utilizador(Perfil::Familiar, $nome);
    $user->utentesACargo()->attach(collect($utentes)->pluck('id'));

    return $user;
}

/** Conta do próprio utente (UC-15.S2). */
function contaUtente(Utente $utente): User
{
    $user = utilizador(Perfil::Utente, $utente->nome);
    $user->update(['utente_id' => $utente->id]);

    return $user;
}

/** Envia um evento B2B como o sistema hospitalar (corpo assinado com HMAC-SHA256). */
function enviarEventoB2B(UnidadeSaude $unidade, array $payload, ?string $assinatura = null): TestResponse
{
    $corpo = json_encode($payload);

    return test()->call('POST', '/api/v1/b2b/hospital/eventos', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_X_UNIDADE_ID' => (string) $unidade->id,
        'HTTP_X_ASSINATURA' => $assinatura ?? EventoHospitalarService::assinar($corpo, $unidade->segredo_b2b),
    ], $corpo);
}
