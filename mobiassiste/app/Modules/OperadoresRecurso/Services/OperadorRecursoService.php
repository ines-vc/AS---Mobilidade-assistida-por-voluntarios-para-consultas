<?php

namespace App\Modules\OperadoresRecurso\Services;

use App\Infraestrutura\TransporteRecurso\TransporteRecursoGateway;
use App\Models\User;
use App\Modules\Notificacoes\Services\NotificacaoService;
use App\Modules\OperadoresRecurso\Models\ServicoRecurso;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use Illuminate\Support\Facades\DB;

/** UC-07 Reencaminhar Pedido para Operador de Recurso (BR-06). */
class OperadorRecursoService
{
    /** BR-06: o operador é acionado quando faltam menos de 2 h para a recolha. */
    public const LIMITE_HORAS = 2;

    public function __construct(
        private readonly TransporteRecursoGateway $operadores,
        private readonly NotificacaoService $notificacoes,
    ) {}

    /**
     * BR-06: sem recurso compatível, o pedido segue para o operador se faltarem menos de 2 h para a recolha
     * e o utente não exigir viatura adaptada (o táxi não é viatura adaptada — BR-02).
     */
    public function aplicavel(PedidoTransporte $pedido): bool
    {
        return ! $pedido->utente->grau_mobilidade->exigeViaturaAdaptada()
            && now()->diffInMinutes($pedido->horaViagem(), false) < self::LIMITE_HORAS * 60;
    }

    /** UC-07 passos 2 a 4. Devolve o serviço aceite, ou null se o operador recusar (UC-07.S2). */
    public function reencaminhar(PedidoTransporte $pedido): ?ServicoRecurso
    {
        $resposta = $this->operadores->solicitar($pedido); // passo 2
        if (! $resposta['aceite']) {
            return null;
        }

        $servico = DB::transaction(function () use ($pedido, $resposta) { // passos 3 e 4
            $servico = ServicoRecurso::create([
                'pedido_id' => $pedido->id, 'operador' => $resposta['operador'], 'referencia' => $resposta['referencia'],
                'motorista' => $resposta['motorista'], 'matricula' => $resposta['matricula'],
                'tarifa_eur' => $resposta['tarifa_eur'], 'estado' => ServicoRecurso::ACEITE, 'aceite_em' => now(),
            ]);
            $pedido->update(['estado' => EstadoPedido::Atribuido]);

            return $servico;
        });

        $mensagem = "O transporte de {$pedido->utente->nome} ({$pedido->dataHoraLocal()}) será feito por {$servico->descricao()}, referência {$servico->referencia}.";
        $destinatarios = collect([$pedido->autor, User::where('utente_id', $pedido->utente_id)->first()])->filter()->unique('id');
        $destinatarios->each(fn (User $u) => $this->notificacoes->notificar($u, 'pedido_reencaminhado', 'Transporte por operador de recurso', $mensagem,
            ['pedido_id' => $pedido->id, 'servico_id' => $servico->id]));

        return $servico;
    }
}
