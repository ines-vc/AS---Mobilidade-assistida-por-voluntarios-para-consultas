# Design: UC-05.S3 + UC-07.S1 - Reencaminhamento para Operador de Recurso

## Context

Ver `proposal.md` e `docs/srs/E4b-SRS.md` (UC-05 E1, UC-07, BR-06, CT-05.8, CT-05.9, CT-07.1).

## Módulos afetados (E5 2.3)

- OperadoresRecurso (passa de "futuro" a 2.º incremento), Matching, Pedidos, Notificacoes; Infraestrutura/TransporteRecurso.

## Endpoints e rotas

- Sem endpoints novos. `POST /portal/matching` e `POST /api/v1/matching/execucoes` passam a devolver `tipo_recurso = operador` e `recurso = "<operador> (operador de recurso)"` para pedidos reencaminhados.

## ADR aplicáveis

- ADR-005 (adaptador `TransporteRecursoGateway` com `SimuladorTransporteRecurso`, escolhido por `MOBIASSISTE_TRANSPORTE_RECURSO`), ADR-003, ADR-006, ADR-002. Sem ADR novo.

## Decisions

- **Quando (BR-06):** só depois de o matching não encontrar recurso elegível (BR-10), se a recolha for daqui a menos de 2 h e o utente não exigir viatura adaptada. Fora do prazo, o pedido aguarda nova execução do matching.
- **Mobilidade severa:** nunca vai de táxi comum (BR-02); a menos de 2 h, o gestor recebe o alerta "Pedido urgente sem viatura adaptada".
- **Serviço:** `servicos_recurso` (operador, referência, motorista, matrícula, tarifa, estado, `aceite_em`); o pedido fica "Atribuído" sem missão (o operador não usa a App do Voluntário).
- **Simulador:** aceita sempre, "Táxis Aveiro", motorista António Pereira, TX-00-01, tarifa convencionada de 15,00 €. A recusa (UC-07.S2) fica para depois.
- **Cancelamento (UC-04):** cancelar o pedido marca o serviço como `cancelado`.

## Risks / Trade-offs

- O reencaminhamento só acontece quando o matching corre; sem execução periódica (agendador), um pedido pode passar o prazo sem ser reencaminhado. A execução periódica exige um ADR novo (ADR-003).
