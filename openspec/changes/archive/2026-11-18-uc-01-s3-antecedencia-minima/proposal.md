# Proposal: UC-01.S3 - Antecedência Inferior a 24 h (E1)

## Why

Pedidos de última hora não podem entrar diretamente no matching sem que a IPSS confirme que há meios. O UC-01.S3 cobre o fluxo de exceção E1: pedidos com menos de 24 h de antecedência ficam "Sob Validação da IPSS" e é emitido um alerta de validação urgente.

## What Changes

- Pedidos com menos de 24 h de antecedência ficam no estado "Sob Validação da IPSS" (BR-01).
- Alerta de validação urgente no ecrã e notificação aos gestores da IPSS.

**Fluxos da SRS cobertos:** Fluxo básico + E1 do UC-01.

**Valor entregue (SRS 3.5):** Os pedidos com menos de 24 h seguem para validação manual da IPSS em vez de se perderem.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-01.S3.

## Impact

- **Módulos (E5 2.3):** Pedidos (regra BR-01); Notificacoes (alerta aos gestores).
- **Endpoints/rotas:** POST /portal/pedidos/resumo (web); POST /portal/pedidos (web).
