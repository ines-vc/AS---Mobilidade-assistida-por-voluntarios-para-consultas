<?php

namespace Database\Seeders\E2E;

use App\Models\User;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Perfis\Models\Utente;
use Carbon\CarbonImmutable;
use InvalidArgumentException;

/**
 * Cenários dos testes Playwright (ADR-002). Partem sempre da BD reposta com o DemoSeeder
 * (contas de teste, Benedita Sousa, Gervásio Silva, Maria Ferreira, voluntários a 3 e 12 km)
 * e acrescentam os dados do caso de teste. Devolvem os ids e tokens de que o teste precisa.
 */
class CenariosE2E
{
    public function preparar(string $nome): array
    {
        $metodo = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $nome))));
        if (! method_exists($this, $metodo)) {
            throw new InvalidArgumentException("Cenário desconhecido: {$nome}");
        }

        return ['cenario' => $nome, ...$this->{$metodo}()];
    }

    /** Só os dados do DemoSeeder. */
    protected function base(): array
    {
        return [
            'utentes' => Utente::pluck('id', 'nome'),
            'unidade_aveiro' => $this->hospital()->id,
        ];
    }

    /** CT-05.1: pedido "Pendente de Triagem" da Benedita (mobilidade ligeira). */
    protected function matchingBenedita(): array
    {
        PedidoTransporte::where('estado', EstadoPedido::PendenteTriagem)->delete(); // só o pedido do CT-05.1
        $pedido = $this->pedido('Benedita Sousa', EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(3)->setTime(10, 30));

        return ['pedido_id' => $pedido->id];
    }

    /** CT-05.3: Gervásio com mobilidade severa e só voluntários com veículo próprio. */
    protected function matchingSeveraSemAdaptada(): array
    {
        Utente::where('nome', 'Gervásio Silva')->first()->update(['grau_mobilidade' => 'severa', 'condicionantes' => 'cadeira de rodas não dobrável, requer rampa']);
        \App\Modules\FrotaParceiros\Models\ViaturaAdaptada::query()->update(['ativa' => false]); // sem frota adaptada
        $pedido = $this->pedido('Gervásio Silva', EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(3)->setTime(10, 30));

        return ['pedido_id' => $pedido->id];
    }

    /** CT-05.2: 100 pedidos "Pendente de Triagem" e token do Gestor da IPSS para a API. */
    protected function cemPedidos(): array
    {
        PedidoTransporte::where('estado', EstadoPedido::PendenteTriagem)->delete();
        for ($dia = 1; $dia <= 100; $dia++) {
            $this->pedido('Benedita Sousa', EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays($dia)->setTime(10, 30), (string) (60000 + $dia));
        }

        return ['token_gestor' => $this->token('gestor@mobiassiste.pt')];
    }

    /** CT-08.2: missão "Atribuída" ao Carlos (3 km), com a notificação de nova missão. */
    protected function missaoAtribuida(): array
    {
        $missao = $this->missao(EstadoMissao::Atribuida, now()->toImmutable()->addDay()->setTime(10, 30));
        app(NotificacaoService::class)->notificar($this->carlos()->user, 'missao_atribuida', 'Nova missão atribuída',
            'Transporte de Benedita Sousa. Abra a App para aceitar.', ['missao_id' => $missao->id]);

        return ['missao_id' => $missao->id, 'token_voluntario' => $this->token('voluntario@mobiassiste.pt')];
    }

    /** CT-08.1: missão "Em Regresso" com recolha há 2h10; concluir agora dá 2h10 de serviço. */
    protected function missaoEmRegresso(): array
    {
        $agora = now()->toImmutable();
        $missao = $this->missao(EstadoMissao::EmRegresso, $agora->subMinutes(70), [
            'aceite_em' => $agora->subHours(3), 'recolha_em' => $agora->subMinutes(130),
            'chegada_em' => $agora->subMinutes(80), 'regresso_em' => $agora->subMinutes(10),
        ]);

        return ['missao_id' => $missao->id, 'token_voluntario' => $this->token('voluntario@mobiassiste.pt')];
    }

    /** CT-11.1 / CT-11.2: utente na consulta nº 48213 do Hospital de Aveiro, voluntário libertado. */
    protected function missaoEmConsulta(): array
    {
        $agora = now()->toImmutable();
        $missao = $this->missao(EstadoMissao::EmConsulta, $agora->subMinutes(30), [
            'aceite_em' => $agora->subDay(), 'recolha_em' => $agora->subMinutes(75), 'chegada_em' => $agora->subMinutes(35),
        ], '48213');
        $hospital = $this->hospital();

        return [
            'missao_id' => $missao->id,
            'token_voluntario' => $this->token('voluntario@mobiassiste.pt'),
            'unidade_id' => $hospital->id,
            'segredo_b2b' => $hospital->segredo_b2b,
        ];
    }

    /** CT-04.2 (CR-01): pedido "Atribuído" ao Carlos com recolha daqui a 1 h e consulta daqui a 2 h. */
    protected function cancelamentoTardioRecolha(): array
    {
        $agora = now()->toImmutable();
        $missao = $this->missao(EstadoMissao::Aceite, $agora->addHours(2), ['aceite_em' => $agora->subDay()]);
        $missao->pedido->update(['data_hora_recolha' => $agora->addHour()]);

        return ['pedido_id' => $missao->pedido_id, 'missao_id' => $missao->id];
    }

    /** CT-06.2 / CT-06.3: a carrinha AA-11-22 tem disponibilidade em 15/01/2027, 08:00–18:00. */
    protected function frotaDisponivel15Jan(): array
    {
        $carrinha = \App\Modules\FrotaParceiros\Models\ViaturaAdaptada::where('matricula', 'AA-11-22')->firstOrFail();
        app(\App\Modules\FrotaParceiros\Services\FrotaService::class)
            ->definirDisponibilidade($carrinha, ['data' => '2027-01-15', 'hora_inicio' => '08:00', 'hora_fim' => '18:00']);

        return ['viatura_id' => $carrinha->id];
    }

    /** CT-05.4: Gervásio (severa); carro comum do Carlos a 1 km; carrinha adaptada AA-11-22 a 8 km, disponível. */
    protected function matchingSeveraComAdaptada(): array
    {
        Utente::where('nome', 'Gervásio Silva')->first()->update(['grau_mobilidade' => 'severa', 'condicionantes' => 'cadeira de rodas não dobrável, requer rampa']);
        $carlos = $this->carlos();
        $carlos->update(['latitude' => \Database\Seeders\DemoSeeder::RECOLHA[0] + 1 / \Database\Seeders\DemoSeeder::KM_POR_GRAU_LAT]);
        $consulta = now()->toImmutable()->addDays(3)->setTime(10, 30);
        $pedido = $this->pedido('Gervásio Silva', EstadoPedido::PendenteTriagem, $consulta);
        $this->disponibilizarCarrinha($consulta);

        return ['pedido_id' => $pedido->id];
    }

    /** CT-05.5: dois pedidos de utentes com mobilidade severa às 10:30 e 11:00 do mesmo dia; uma só carrinha. */
    protected function doisPedidosSeverosUmaCarrinha(): array
    {
        $severa = ['grau_mobilidade' => 'severa', 'condicionantes' => 'cadeira de rodas não dobrável, requer rampa'];
        Utente::where('nome', 'Gervásio Silva')->first()->update($severa);
        $albertina = Utente::create(['nome' => 'Albertina Costa', 'ipss_id' => Utente::where('nome', 'Gervásio Silva')->value('ipss_id'),
            'morada_recolha' => 'Rua do Sol, 3, Aveiro', 'latitude' => \Database\Seeders\DemoSeeder::RECOLHA[0], 'longitude' => \Database\Seeders\DemoSeeder::RECOLHA[1], ...$severa]);
        $dia = now()->toImmutable()->addDays(3);
        $p1 = $this->pedido('Gervásio Silva', EstadoPedido::PendenteTriagem, $dia->setTime(10, 30), '1');
        $p2 = $this->pedido('Albertina Costa', EstadoPedido::PendenteTriagem, $dia->setTime(11, 0), '2');
        $this->disponibilizarCarrinha($dia);

        return ['primeiro' => $p1->id, 'segundo' => $p2->id];
    }

    /** CT-05.6: Carlos e Sofia a 3 km; o Carlos com 4 missões concluídas nos últimos 30 dias, a Sofia com 1. */
    protected function desempateMissoes(): array
    {
        PedidoTransporte::where('estado', EstadoPedido::PendenteTriagem)->delete();
        $sofia = Voluntario::create(['nome' => 'Sofia Martins', 'tipo_veiculo' => 'proprio',
            'latitude' => $this->carlos()->latitude, 'longitude' => $this->carlos()->longitude]);
        foreach ([[$this->carlos(), 4], [$sofia, 1]] as [$v, $n]) {
            for ($i = 1; $i <= $n; $i++) {
                $m = $this->missao(EstadoMissao::Concluida, now()->toImmutable()->subDays(5 + $i), [], "8{$v->id}{$i}");
                $m->update(['voluntario_id' => $v->id, 'concluida_em' => now()->subDays(5 + $i)]);
                $m->pedido->update(['estado' => EstadoPedido::Concluido]);
            }
        }
        $pedido = $this->pedido('Benedita Sousa', EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(3)->setTime(10, 30));

        return ['pedido_id' => $pedido->id, 'token_gestor' => $this->token('gestor@mobiassiste.pt')];
    }

    /** CT-05.7: o Carlos tem missão com recolha 09:45 e consulta 10:30 (reservado até 12:30); novo pedido com recolha 12:00. */
    protected function janelaReservada(): array
    {
        PedidoTransporte::where('estado', EstadoPedido::PendenteTriagem)->delete();
        $dia = now()->toImmutable()->addDays(3);
        $this->missao(EstadoMissao::Aceite, $dia->setTime(10, 30)->shiftTimezone(config('mobiassiste.fuso_local'))->utc());
        $pedido = $this->pedido('Benedita Sousa', EstadoPedido::PendenteTriagem, $dia->setTime(12, 45), '2');

        return ['pedido_id' => $pedido->id, 'token_gestor' => $this->token('gestor@mobiassiste.pt')];
    }

    /** CT-05.8 / CT-07.1: nenhum voluntário disponível; pedido da Benedita (ligeira) com recolha daqui a 1h30. */
    protected function semVoluntariosRecolha1h30(): array
    {
        return $this->semVoluntarios(now()->toImmutable()->addMinutes(90));
    }

    /** CT-05.9: igual, mas com a recolha daqui a 2 dias. */
    protected function semVoluntariosRecolha2Dias(): array
    {
        return $this->semVoluntarios(now()->toImmutable()->addDays(2));
    }

    protected function semVoluntarios(CarbonImmutable $recolha): array
    {
        PedidoTransporte::where('estado', EstadoPedido::PendenteTriagem)->delete();
        Voluntario::query()->update(['disponivel' => false]);
        $u = Utente::where('nome', 'Benedita Sousa')->firstOrFail();
        $pedido = PedidoTransporte::create([
            'utente_id' => $u->id, 'unidade_saude_id' => $this->hospital()->id, 'numero_consulta' => '48213',
            'data_hora_consulta' => $recolha->addMinutes(45), 'data_hora_recolha' => $recolha,
            'ponto_recolha' => $u->morada_recolha, 'recolha_latitude' => $u->latitude, 'recolha_longitude' => $u->longitude,
            'canal' => 'portal', 'criado_por' => User::where('email', 'tecnico@mobiassiste.pt')->value('id'),
            'estado' => EstadoPedido::PendenteTriagem,
        ]);

        return ['pedido_id' => $pedido->id, 'token_gestor' => $this->token('gestor@mobiassiste.pt')];
    }

    /** CT-01.12 (CR-01): utente cuja morada não tem localização. */
    protected function utenteSemLocalizacao(): array
    {
        $u = Utente::create(['nome' => 'Albano Rocha', 'ipss_id' => Utente::where('nome', 'Benedita Sousa')->value('ipss_id'),
            'grau_mobilidade' => 'ligeira', 'morada_recolha' => 'Lugar da Quinta, s/n, Aveiro', 'latitude' => null, 'longitude' => null]);

        return ['utente_id' => $u->id];
    }

    /** CT-04.3 (CR-01): série semanal da Benedita em 04, 11, 18 e 25/01/2027 (pedido pelo técnico). */
    protected function serieSemanal(): array
    {
        $tecnico = User::where('email', 'tecnico@mobiassiste.pt')->firstOrFail();
        $primeiro = app(\App\Modules\Pedidos\Services\PedidoService::class)->submeter([
            'utente_id' => Utente::where('nome', 'Benedita Sousa')->value('id'), 'unidade_saude_id' => $this->hospital()->id,
            'data' => '2027-01-04', 'hora' => '10:30', 'hora_recolha' => null, 'numero_consulta' => '48213',
            'ponto_recolha' => 'Rua do Lar São José, 12, 3810-100 Aveiro', 'recorrente' => '1', 'periodicidade' => 'semanal', 'data_fim' => '2027-01-25',
        ], $tecnico);
        $serie = PedidoTransporte::where('serie_id', $primeiro->serie_id)->orderBy('data_hora_consulta')->pluck('id');

        return ['serie' => $serie];
    }

    /** CT-15.5: a Benedita tem 2 pedidos e o Gervásio tem 1. */
    protected function utenteDoisPedidos(): array
    {
        $p1 = $this->pedido('Benedita Sousa', EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(4)->setTime(10, 30), '71001');
        $this->pedido('Benedita Sousa', EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(8)->setTime(10, 30), '71002');
        $g = $this->pedido('Gervásio Silva', EstadoPedido::PendenteTriagem, now()->toImmutable()->addDays(6)->setTime(10, 30), '71003');

        return ['pedido_benedita' => $p1->id, 'pedido_gervasio' => $g->id];
    }

    // ------------------------------------------------------------------ apoio

    /** Disponibilidade da carrinha AA-11-22 das 08:00 às 18:00 do dia (hora local). */
    protected function disponibilizarCarrinha(CarbonImmutable $diaLocal): void
    {
        $carrinha = \App\Modules\FrotaParceiros\Models\ViaturaAdaptada::where('matricula', 'AA-11-22')->firstOrFail();
        app(\App\Modules\FrotaParceiros\Services\FrotaService::class)
            ->definirDisponibilidade($carrinha, ['data' => $diaLocal->format('Y-m-d'), 'hora_inicio' => '08:00', 'hora_fim' => '18:00']);
    }

    protected function hospital(): UnidadeSaude
    {
        return UnidadeSaude::where('nome', 'Hospital de Aveiro')->firstOrFail();
    }

    protected function carlos(): Voluntario
    {
        return Voluntario::where('nome', 'Carlos Mendes')->firstOrFail();
    }

    protected function token(string $email): string
    {
        return User::where('email', $email)->firstOrFail()->createToken('e2e')->plainTextToken;
    }

    /** Pedido com a consulta em hora local e a recolha 45 min antes (BR-07). */
    protected function pedido(string $utente, EstadoPedido $estado, CarbonImmutable $consultaLocal, string $numero = '48213', ?CarbonImmutable $recolha = null): PedidoTransporte
    {
        $u = Utente::where('nome', $utente)->firstOrFail();
        $consulta = $consultaLocal->shiftTimezone(config('mobiassiste.fuso_local'))->utc();

        return PedidoTransporte::create([
            'utente_id' => $u->id, 'unidade_saude_id' => $this->hospital()->id, 'numero_consulta' => $numero,
            'data_hora_consulta' => $consulta, 'data_hora_recolha' => $recolha ?? $consulta->subMinutes(45),
            'ponto_recolha' => $u->morada_recolha, 'recolha_latitude' => $u->latitude, 'recolha_longitude' => $u->longitude,
            'canal' => 'portal', 'criado_por' => User::where('email', 'tecnico@mobiassiste.pt')->value('id'), 'estado' => $estado,
        ]);
    }

    /** Missão do Carlos para um pedido da Benedita; $consulta em UTC (relativa a agora). */
    protected function missao(EstadoMissao $estado, CarbonImmutable $consulta, array $carimbos = [], string $numero = '48213'): Missao
    {
        $u = Utente::where('nome', 'Benedita Sousa')->firstOrFail();
        $pedido = PedidoTransporte::create([
            'utente_id' => $u->id, 'unidade_saude_id' => $this->hospital()->id, 'numero_consulta' => $numero,
            'data_hora_consulta' => $consulta, 'data_hora_recolha' => $consulta->subMinutes(45),
            'ponto_recolha' => $u->morada_recolha, 'recolha_latitude' => $u->latitude, 'recolha_longitude' => $u->longitude,
            'canal' => 'portal', 'criado_por' => User::where('email', 'tecnico@mobiassiste.pt')->value('id'),
            'estado' => EstadoPedido::Atribuido,
        ]);

        return Missao::create([
            'pedido_id' => $pedido->id, 'voluntario_id' => $this->carlos()->id, 'estado' => $estado,
            'distancia_km' => 3, 'atribuida_em' => now()->subDays(2), ...$carimbos,
        ]);
    }
}
