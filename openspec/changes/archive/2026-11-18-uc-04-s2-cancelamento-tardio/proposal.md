# Proposal: UC-04.S2 - Cancelamento Tardio (E1)

## Why

Um cancelamento em cima da hora pode apanhar o voluntário já a caminho. O UC-04.S2 marca estes casos como "cancelamento tardio" e avisa de imediato o voluntário e o Gestor da IPSS.

## What Changes

- Cancelamentos a menos de 2 h da viagem ficam marcados como "cancelamento tardio".
- Notificação imediata ao voluntário e aos gestores da IPSS.

**Fluxos da SRS cobertos:** Fluxo básico + E1 do UC-04.

**Valor entregue (SRS 3.5):** Cancelamentos com menos de 2 h são tratados de forma controlada.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-04.S2.

## Impact

- **Módulos (E5 2.3):** Pedidos; Missoes; Notificacoes.
- **Endpoints/rotas:** POST /portal/pedidos/{id}/cancelamento (web).
