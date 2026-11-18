# Proposal: UC-03.S2 - Filtrar Pedidos e Histórico Vazio (A1 + E1)

## Why

Com o tempo o histórico cresce e o requerente precisa de encontrar depressa os pedidos de um estado; um utente novo deve perceber que ainda não tem pedidos. O UC-03.S2 cobre o filtro (A1) e a mensagem de histórico vazio (E1).

## What Changes

- Filtro por estado no ecrã "Histórico e Pedidos" (A1).
- Mensagem "Não existem pedidos registados" quando o utente não tem pedidos (E1).

**Fluxos da SRS cobertos:** Fluxo básico + A1 + E1 do UC-03.

**Valor entregue (SRS 3.5):** O requerente filtra os pedidos e é informado quando não há resultados.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-03.S2.

## Impact

- **Módulos (E5 2.3):** Pedidos.
- **Endpoints/rotas:** GET /portal/utentes/{id}/pedidos?estado={estado} (web).
