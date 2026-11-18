# Proposal: UC-03.S1 - Consultar Histórico e Estado de Pedidos (fluxo básico)

## Why

Técnicos e famílias querem saber, sem telefonar, se o transporte já tem voluntário e a que horas. O UC-03.S1 mostra o histórico de pedidos do utente e o detalhe de cada um.

## What Changes

- Ecrã "Histórico e Pedidos" do utente com todos os pedidos e o respetivo estado.
- Detalhe do pedido com o voluntário atribuído, o horário e o estado.

**Fluxos da SRS cobertos:** Fluxo básico do UC-03.

**Valor entregue (SRS 3.5):** O requerente vê o estado e o histórico dos seus pedidos.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-03.S1.

## Impact

- **Módulos (E5 2.3):** Pedidos (PedidoService::historico); Missoes (voluntário atribuído).
- **Endpoints/rotas:** GET /portal/utentes/{id}/pedidos (web); GET /portal/pedidos/{id} (web).
