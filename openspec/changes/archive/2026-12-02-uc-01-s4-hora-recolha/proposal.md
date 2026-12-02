# Proposal: UC-01.S4 - Indicar a Hora de Recolha (CR-01)

## Why

O voluntário precisa de saber a que horas recolher o utente; até agora o pedido só tinha a hora da consulta. O CR-01 acrescenta a hora de recolha ao passo 3 do fluxo básico do UC-01 (BR-07).

## What Changes

- Campo obrigatório "Hora de recolha" no formulário de pedido (Portal e área do utente).
- Validação: a hora de recolha é anterior à hora da consulta, no mesmo dia (BR-07).
- Hora de recolha no resumo, no detalhe, no histórico e na App do Voluntário.
- O cancelamento tardio (UC-04.S2) passa a contar a partir da hora de recolha (hora da viagem).

**Origem:** change request CR-01 — `docs/srs/CR-alteracoes-SRS.md`.

**Fluxos da SRS cobertos:** Fluxo básico do UC-01 (passo 3 revisto).

**Valor entregue:** O voluntário sabe a que horas recolher o utente.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-01.S4.

## Impact

- **Módulos (E5 2.3):** Pedidos (PedidoService::validar, PedidoTransporte.data_hora_recolha); Missoes (App do Voluntário mostra a recolha).
- **Rotas/endpoints:** POST /portal/pedidos/resumo e POST /portal/pedidos (web); POST /utente/u/{utente}/pedidos/resumo e POST /utente/u/{utente}/pedidos (web, UC-15).
