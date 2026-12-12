<?php

namespace App\Modules\Matching\Console;

use App\Modules\Matching\Services\MatchingService;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Illuminate\Console\Command;
use Throwable;

/** Atribui um único pedido (UC-05), num processo próprio. Usado pela experiência de concorrência. */
class AtribuirPedido extends Command
{
    protected $signature = 'matching:atribuir {pedido : ID do pedido} {--pausa=0 : ms com a transação aberta, depois dos bloqueios}';

    protected $description = 'Atribui um pedido "Pendente de Triagem" (UC-05) e escreve o resultado em JSON';

    public function handle(MatchingService $matching): int
    {
        config(['mobiassiste.matching_pausa_ms' => (int) $this->option('pausa')]);
        $inicio = microtime(true);
        try {
            $missao = $matching->atribuir(PedidoTransporte::with('utente')->findOrFail($this->argument('pedido')));
            $resultado = ['atribuido' => $missao !== null, 'recurso' => $missao?->recursoNome(), 'erro' => null];
        } catch (Throwable $e) {
            $resultado = ['atribuido' => false, 'recurso' => null, 'erro' => class_basename($e).': '.$e->getMessage()];
        }

        $this->line(json_encode([
            'pedido' => (int) $this->argument('pedido'), ...$resultado,
            'inicio' => $inicio, 'fim' => microtime(true),
        ], JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
