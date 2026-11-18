# Design: UC-03.S1 - Consultar Histórico e Estado de Pedidos (fluxo básico)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-03.S1.

## Módulos afetados (E5 2.3)

- Pedidos (PedidoService::historico)
- Missoes (voluntário atribuído)

## Endpoints e rotas (E5 3.1)

- GET /portal/utentes/{id}/pedidos (web)
- GET /portal/pedidos/{id} (web)

## ADR aplicáveis

- ADR-003
- ADR-004

## Decisions

- **Ordem:** pedidos ordenados pela data da consulta, mais recente primeiro.
- **Voluntário:** obtido da missão ativa ou concluída associada ao pedido.

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
