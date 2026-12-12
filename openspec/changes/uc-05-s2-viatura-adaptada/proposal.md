# Proposal: UC-05.S2 - Afetação de Viatura Adaptada de Parceiro (A1) e regras de seleção (MOBI-03)

## Why

Utentes com mobilidade severa (cadeira de rodas não dobrável) não podem ir em carro próprio de voluntário (BR-02); até agora o matching deixava-os sem resposta. O UC-05.S2 cobre o fluxo alternativo A1 do UC-05: estes pedidos são atribuídos a uma carrinha adaptada de um parceiro, disponível no calendário (UC-06). A revisão do docente (issue MOBI-03) pediu ainda que a especificação separe as condições de exclusão, a ordenação e o desempate, e que a janela reservada represente a duração do serviço: estas regras ficam na BR-10 e alteram o requirement do UC-05.S1.

## What Changes

- **MODIFIED** `UC-05 Calcular e atribuir voluntário`: exclusão / ordenação / desempate explícitos (BR-10), janela reservada da recolha até à consulta + 2 h, pedidos processados por ordem da consulta; novos scenarios CT-05.6 (desempate) e CT-05.7 (janela); CT-05.1 a CT-05.3 mantêm-se.
- **ADDED** `UC-05 Afetação de viatura adaptada de parceiro`: mobilidade severa → só viaturas adaptadas disponíveis; a proximidade não compensa a incompatibilidade (CT-05.4); duas atribuições sobre o mesmo recurso (CT-05.5).
- Missões passam a poder ser de uma viatura adaptada; o gestor é notificado da reserva.

**Fluxos da SRS cobertos:** UC-05 fluxo básico (passos 3 a 5 revistos) e A1 — `docs/srs/E4b-SRS.md` 3.4.2, BR-02, BR-10.

**Valor entregue:** utentes com mobilidade severa recebem uma viatura adaptada; a atribuição é previsível e justificável.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: requirement do UC-05 alterado (MODIFIED) e requirement novo do UC-05.S2.

## Impact

- **Módulos (E5 2.3):** Matching (`MatchingService::elegiveis`, ordenação BR-10); Missoes (`janela`, `ocupadoNaJanela`, `concluidasUltimos30Dias`, missão com `viatura_id`); FrotaParceiros (`estaDisponivel`); Notificacoes.
- **Rotas/endpoints:** `POST /portal/matching`, `POST /api/v1/matching/execucoes` (resposta com `recurso` e `tipo_recurso`).
