<?php

namespace App\Modules\IntegracaoSaude\Services;

use App\Infraestrutura\Mapas\MapsGateway;
use App\Modules\IntegracaoSaude\Models\EventoB2B;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\Missoes\Services\MissaoService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * UC-11 Receber Alerta B2B de Fim de Consulta (E5 2.4).
 * Protocolo: X-Unidade-Id + X-Assinatura = hex(HMAC-SHA256(segredo, corpo)).
 */
class EventoHospitalarService
{
    public function __construct(
        private readonly MissaoService $missoes,
        private readonly MapsGateway $mapas,
    ) {}

    public static function assinar(string $corpo, string $segredo): string
    {
        return hash_hmac('sha256', $corpo, $segredo);
    }

    /** @return array{0:int, 1:array} [código HTTP, corpo da resposta] */
    public function receber(string $corpo, ?string $unidadeId, ?string $assinatura): array
    {
        // Passo 3: autenticidade
        $unidade = $unidadeId ? UnidadeSaude::find($unidadeId) : null;
        if (! $unidade || ! $unidade->segredo_b2b || ! $assinatura
            || ! hash_equals(self::assinar($corpo, $unidade->segredo_b2b), $assinatura)) {
            return [401, ['erro' => 'Assinatura inválida.']];
        }

        // Passo 3: dados
        $v = Validator::make(json_decode($corpo, true) ?? [], [
            'id_evento' => ['required', 'string', 'max:100'],
            'tipo' => ['required', 'in:fim_consulta,entrada_consulta'],
            'numero_consulta' => ['required', 'string', 'max:30'],
            'ocorrido_em' => ['required', 'date'],
        ]);
        if ($v->fails()) {
            return [422, ['erro' => 'Payload inválido.', 'detalhes' => $v->errors()->toArray()]];
        }
        $dados = $v->validated();

        // Idempotência
        $existente = EventoB2B::where('unidade_saude_id', $unidade->id)->where('id_evento', $dados['id_evento'])->first();
        if ($existente) {
            return [202, ['estado' => 'duplicado', 'missao_id' => $existente->missao_id]];
        }

        $ocorrido = CarbonImmutable::parse($dados['ocorrido_em'])->utc();

        if ($dados['tipo'] === 'entrada_consulta') { // tratado no UC-12 (épico #4); só se regista
            $this->registar($unidade, $dados, $ocorrido, null);

            return [202, ['estado' => 'registado']];
        }

        // Passo 4: correlação pelo nº da consulta
        $missao = $this->missoes->emConsulta($unidade->id, $dados['numero_consulta']);
        if (! $missao) {
            $this->registar($unidade, $dados, $ocorrido, null);

            return [404, ['erro' => 'Nenhuma missão em consulta para este número.']];
        }

        // Passos 4 a 6: notificação com rota de regresso e carimbos (BR-05)
        DB::transaction(function () use ($unidade, $dados, $ocorrido, $missao) {
            $url = $this->mapas->urlRota(
                $unidade->latitude, $unidade->longitude,
                $missao->pedido->recolha_latitude, $missao->pedido->recolha_longitude,
            );
            $this->missoes->registarFimConsulta($missao, $ocorrido, $url);
            $this->registar($unidade, $dados, $ocorrido, $missao->id);
        });

        return [202, ['estado' => 'aceite', 'missao_id' => $missao->id]];
    }

    private function registar(UnidadeSaude $unidade, array $dados, CarbonImmutable $ocorrido, ?int $missaoId): void
    {
        EventoB2B::create([
            'unidade_saude_id' => $unidade->id,
            'id_evento' => $dados['id_evento'],
            'tipo' => $dados['tipo'],
            'numero_consulta' => $dados['numero_consulta'],
            'ocorrido_em' => $ocorrido,
            'missao_id' => $missaoId,
        ]);
    }
}
