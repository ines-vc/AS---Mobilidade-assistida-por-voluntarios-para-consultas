# Design: UC-04.S2 - Cancelamento Tardio (E1)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-04.S2.

## Módulos afetados (E5 2.3)

- Pedidos
- Missoes
- Notificacoes

## Endpoints e rotas (E5 3.1)

- POST /portal/pedidos/{id}/cancelamento (web)

## ADR aplicáveis

- ADR-003
- ADR-006

## Decisions

- **Limite:** menos de 2 h entre o cancelamento e a hora da consulta → `cancelamento_tardio = true`.
- **Motivo:** opcional no cancelamento tardio (o CT-04.2 não indica motivo).

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
