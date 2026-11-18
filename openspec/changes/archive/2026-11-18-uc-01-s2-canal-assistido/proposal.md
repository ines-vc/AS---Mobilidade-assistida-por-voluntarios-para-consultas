# Proposal: UC-01.S2 - Solicitar Transporte por Canal Assistido (A1)

## Why

Muitos utentes não usam a app nem o portal e pedem o transporte por telefone à IPSS. O UC-01.S2 cobre o fluxo alternativo A1: o operador da IPSS regista o pedido em nome do utente, ficando identificado o canal "assistido" e o operador responsável.

## What Changes

- O operador da IPSS pode abrir o formulário de pedido para qualquer utente elegível (A1, regressa ao passo 3).
- O pedido guarda o canal ("portal" ou "assistido") e o utilizador que o registou.

**Fluxos da SRS cobertos:** Fluxo básico + A1 do UC-01.

**Valor entregue (SRS 3.5):** Um utente sem literacia digital consegue pedir transporte por telefone.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-01.S2.

## Impact

- **Módulos (E5 2.3):** Pedidos (canal e autor do pedido); Perfis (elegibilidade BR-03); IdentidadeAcesso (perfil operador_ipss).
- **Endpoints/rotas:** GET /portal/pedidos/novo?utente={id} (web); POST /portal/pedidos/resumo (web); POST /portal/pedidos (web).
