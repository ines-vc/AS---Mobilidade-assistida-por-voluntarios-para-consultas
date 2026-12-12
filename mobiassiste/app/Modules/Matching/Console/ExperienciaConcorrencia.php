<?php

namespace App\Modules\Matching\Console;

use App\Models\User;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Perfis\Models\Utente;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

/**
 * Experiência de concorrência do matching (SCRUM-31, issue MOBI-03): dois processos tentam, ao mesmo tempo,
 * atribuir dois pedidos com janelas sobrepostas quando só há um voluntário (Carlos Mendes).
 * Resultado esperado (BR-10): exatamente uma missão; um pedido "Atribuído" e o outro "Pendente de Triagem".
 * Apaga e recria a BD: só corre com APP_ENV=concorrencia ou e2e.
 */
class ExperienciaConcorrencia extends Command
{
    protected $signature = 'matching:experiencia-concorrencia {--pausa=1500 : ms de cada transação aberta depois dos bloqueios}';

    protected $description = 'Duas atribuições simultâneas do mesmo voluntário (UC-05, BR-10): mostra o estado final';

    public function handle(): int
    {
        if (! app()->environment('concorrencia', 'e2e')) {
            $this->error('Só corre com APP_ENV=concorrencia ou e2e (apaga e recria a base de dados).');

            return self::FAILURE;
        }

        $motor = DB::connection()->getDriverName().' '.DB::connection()->getPdo()->getAttribute(\PDO::ATTR_SERVER_VERSION);
        $this->info("Base de dados: {$motor}");
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
        [$p1, $p2] = $this->cenario();

        $pausa = (int) $this->option('pausa');
        $processos = collect([$p1, $p2])->map(fn (PedidoTransporte $p) => new Process(
            [PHP_BINARY, base_path('artisan'), 'matching:atribuir', (string) $p->id, "--pausa={$pausa}"], base_path(), null, null, 60,
        ));
        $processos->each->start();       // os dois arrancam ao mesmo tempo
        $processos->each->wait();

        $linhas = $processos->map(function (Process $proc) {
            $saida = collect(explode("\n", trim($proc->getOutput())))->last();

            return json_decode($saida, true) ?? ['erro' => trim($proc->getErrorOutput()) ?: $saida];
        });
        $t0 = $linhas->min('inicio');

        $this->table(['Pedido', 'Início (ms)', 'Fim (ms)', 'Atribuído', 'Recurso', 'Erro'], $linhas->map(fn ($l) => [
            $l['pedido'] ?? '?',
            isset($l['inicio']) ? round(($l['inicio'] - $t0) * 1000) : '?',
            isset($l['fim']) ? round(($l['fim'] - $t0) * 1000) : '?',
            ($l['atribuido'] ?? false) ? 'sim' : 'não', $l['recurso'] ?? '—', $l['erro'] ?? '—',
        ])->all());

        $estados = collect([$p1, $p2])->map(fn ($p) => $p->refresh()->estado);
        $missoes = Missao::where('voluntario_id', Voluntario::where('nome', 'Carlos Mendes')->value('id'))->count();
        $this->line('Estado final: pedido '.$p1->id.' "'.$estados[0]->value.'", pedido '.$p2->id.' "'.$estados[1]->value."\"; missões do Carlos: {$missoes}");

        $estadoCerto = $missoes === 1
            && $estados->filter(fn ($e) => $e === EstadoPedido::Atribuido)->count() === 1
            && $estados->filter(fn ($e) => $e === EstadoPedido::PendenteTriagem)->count() === 1;
        $comErro = $linhas->contains(fn ($l) => ! empty($l['erro']));

        if (! $estadoCerto) {
            $this->error('RESULTADO: diferente do esperado (BR-10 violada).');
        } elseif ($comErro) {
            $this->error('RESULTADO: estado conforme, mas um processo falhou com erro (sem garantia de exclusividade).');
        } else {
            $this->info('RESULTADO: conforme a BR-10 — o segundo processo esperou e não atribuiu o mesmo voluntário.');
        }

        return $estadoCerto && ! $comErro ? self::SUCCESS : self::FAILURE;
    }

    /** @return array{0: PedidoTransporte, 1: PedidoTransporte} dois pedidos com janelas sobrepostas; só o Carlos disponível */
    private function cenario(): array
    {
        PedidoTransporte::where('estado', EstadoPedido::PendenteTriagem)->delete();
        Voluntario::where('nome', '!=', 'Carlos Mendes')->update(['disponivel' => false]);
        $hospital = UnidadeSaude::where('nome', 'Hospital de Aveiro')->firstOrFail();
        $tecnico = User::where('email', 'tecnico@mobiassiste.pt')->value('id');
        $dia = now()->toImmutable()->setTimezone(config('mobiassiste.fuso_local'))->addDays(3);

        return collect([['Benedita Sousa', '10:30'], ['Maria Ferreira', '11:00']])->map(function ($d) use ($hospital, $tecnico, $dia) {
            $u = Utente::where('nome', $d[0])->firstOrFail();
            [$h, $m] = explode(':', $d[1]);
            $consulta = $dia->setTime((int) $h, (int) $m)->utc();

            return PedidoTransporte::create([
                'utente_id' => $u->id, 'unidade_saude_id' => $hospital->id, 'numero_consulta' => '7700'.$h,
                'data_hora_consulta' => $consulta, 'data_hora_recolha' => $consulta->subMinutes(45), 'recolha_origem' => 'antecipada',
                'ponto_recolha' => $u->morada_recolha, 'recolha_latitude' => $u->latitude, 'recolha_longitude' => $u->longitude,
                'canal' => 'portal', 'criado_por' => $tecnico, 'estado' => EstadoPedido::PendenteTriagem,
            ]);
        })->all();
    }
}
