<?php

namespace App\Modules\IntegracaoSaude\Console;

use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\IntegracaoSaude\Services\EventoHospitalarService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Simulador do Sistema Hospitalar (ADR-005): envia um webhook assinado, como faria o hospital.
 * Ex.: docker compose exec app php artisan simular:fim-consulta 48213
 */
class SimularFimConsulta extends Command
{
    protected $signature = 'simular:fim-consulta {numero : Nº da consulta}
                            {--unidade= : ID da unidade de saúde (por omissão, Hospital de Aveiro)}
                            {--url=http://127.0.0.1:8000 : URL base da aplicação}';

    protected $description = 'Simula o Sistema Hospitalar a enviar o evento B2B de fim de consulta (UC-11)';

    public function handle(): int
    {
        $unidade = $this->option('unidade')
            ? UnidadeSaude::findOrFail($this->option('unidade'))
            : UnidadeSaude::where('nome', 'Hospital de Aveiro')->firstOrFail();

        $corpo = json_encode([
            'id_evento' => (string) Str::uuid(),
            'tipo' => 'fim_consulta',
            'numero_consulta' => (string) $this->argument('numero'),
            'ocorrido_em' => now()->toIso8601String(),
        ]);

        $resposta = Http::withHeaders([
            'X-Unidade-Id' => (string) $unidade->id,
            'X-Assinatura' => EventoHospitalarService::assinar($corpo, $unidade->segredo_b2b),
        ])->withBody($corpo, 'application/json')
            ->post(rtrim($this->option('url'), '/').'/api/v1/b2b/hospital/eventos');

        $this->line("{$unidade->nome} → HTTP {$resposta->status()} ".$resposta->body());

        return $resposta->successful() ? self::SUCCESS : self::FAILURE;
    }
}
