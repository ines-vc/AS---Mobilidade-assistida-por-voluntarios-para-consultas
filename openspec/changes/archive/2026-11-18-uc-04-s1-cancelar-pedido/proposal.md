# Proposal: UC-04.S1 - Cancelar Pedido de Transporte (fluxo básico)

## Why

Quando uma consulta é desmarcada, o voluntário não pode fazer a viagem em vão. O UC-04.S1 permite cancelar o pedido, avisa o voluntário e liberta-o para outras missões nesse horário.

## What Changes

- Ação "Cancelar pedido" no detalhe do pedido, com motivo.
- Cancelamento da missão associada, notificação do voluntário e libertação do horário.

**Fluxos da SRS cobertos:** Fluxo básico do UC-04.

**Valor entregue (SRS 3.5):** O requerente cancela um pedido e liberta os recursos.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-04.S1.

## Impact

- **Módulos (E5 2.3):** Pedidos (PedidoService::cancelar); Missoes (cancelar missão e disponibilidade); Notificacoes.
- **Endpoints/rotas:** POST /portal/pedidos/{id}/cancelamento (web).
