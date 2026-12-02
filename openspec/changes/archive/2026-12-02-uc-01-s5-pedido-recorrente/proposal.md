# Proposal: UC-01.S5 - Pedido para Consultas Recorrentes (A2) (CR-02)

## Why

Utentes em tratamento (fisioterapia, hemodiálise, consultas de seguimento) têm consultas que se repetem; pedir o transporte uma a uma é repetitivo. O CR-02 acrescenta o fluxo alternativo A2 ao UC-01: ao registar, indica-se se a consulta é recorrente e até quando (BR-08).

## What Changes

- Pergunta "A consulta é recorrente?" no formulário, com periodicidade (semanal, quinzenal, mensal) e data-limite.
- Resumo com a lista das datas das ocorrências.
- Um pedido por ocorrência, ligados pela mesma série, cada um com o seu estado (BR-01).

**Origem:** change request CR-02 — `docs/srs/CR-alteracoes-SRS.md`.

**Fluxos da SRS cobertos:** Fluxo básico + A2 do UC-01.

**Valor entregue:** Uma consulta que se repete é pedida uma só vez.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-01.S5.

## Impact

- **Módulos (E5 2.3):** Pedidos (PedidoService::ocorrencias, PedidoService::submeter); Notificacoes.
- **Rotas/endpoints:** POST /portal/pedidos/resumo e POST /portal/pedidos (web); POST /utente/u/{utente}/pedidos/resumo e POST /utente/u/{utente}/pedidos (web, UC-15).
