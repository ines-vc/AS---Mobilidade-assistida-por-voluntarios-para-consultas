# Proposal: UC-05.S3 + UC-07.S1 - Reencaminhamento para Operador de Recurso

## Why

Quando não há voluntário nem viatura adaptada compatível, o pedido ficava sem resposta até ao dia da consulta. A SRS prevê que, a menos de 2 h da viagem, o sistema acione um Táxi/TVDE parceiro (BR-06). Esta change entrega dois slices que só têm valor em conjunto: o **UC-05.S3** (fluxo de exceção E1 do matching, que deteta a falta de recurso e aciona o UC-07) e o **UC-07.S1** (fluxo básico do UC-07, que despacha o pedido para o operador). O UC-05.S3 não tem comportamento observável sem o UC-07.S1; por isso seguem na mesma change, com um requirement por slice.

## What Changes

- **ADDED** `UC-05 Reencaminhamento por indisponibilidade da rede` (UC-05.S3): sem recurso compatível e a menos de 2 h da recolha → UC-07; fora desse prazo o pedido fica "Pendente de Triagem"; utentes com mobilidade severa não vão de táxi (BR-02) e o gestor é alertado.
- **ADDED** `UC-07 Reencaminhar pedido para operador de recurso` (UC-07.S1, capability nova): o operador aceita à tarifa convencionada; o pedido fica "Atribuído" com motorista, matrícula e referência; o autor do pedido (e o utente, se tiver conta) é notificado.
- Adaptador `TransporteRecursoGateway` com simulador (ADR-005).

**Fluxos da SRS cobertos:** UC-05 E1 e UC-07 fluxo básico — `docs/srs/E4b-SRS.md` 3.4.2, 3.4.7, BR-06 (clarificada).

**Valor entregue:** sem rede disponível, o pedido é assegurado por um táxi/TVDE parceiro.

## Capabilities

### New Capabilities
- `operador-recurso`

### Modified Capabilities
- `transporte-assistido`: requirement novo do UC-05.S3.

## Impact

- **Módulos (E5 2.3):** OperadoresRecurso (novo: `ServicoRecurso`, `OperadorRecursoService`); Infraestrutura/TransporteRecurso (gateway + simulador); Matching (`semRecurso`); Pedidos (recurso atribuído, cancelamento do serviço).
- **Rotas/endpoints:** `POST /portal/matching`, `POST /api/v1/matching/execucoes` (`tipo_recurso = operador`); `GET /portal/pedidos/{id}` mostra o serviço.
