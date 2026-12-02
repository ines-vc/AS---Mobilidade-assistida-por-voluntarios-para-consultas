# Proposal: UC-15.S1 - Área do Familiar/Cuidador (CR-03)

## Why

Muitas vezes é o familiar ou cuidador quem trata das consultas do idoso. O CR-03 cria uma área na aplicação onde o familiar pede e acompanha os transportes dos utentes a seu cargo e mantém o perfil de mobilidade, sem depender do técnico social (UC-15, BR-09).

## What Changes

- Perfis de conta `familiar` e associação familiar ↔ utente (tabela `familiar_utente`).
- Área `/utente` mobile-first: lista dos utentes a cargo, histórico, novo pedido, cancelamento e perfil.
- Acesso recusado a utentes não associados (E1).

**Origem:** change request CR-03 — `docs/srs/CR-alteracoes-SRS.md`.

**Fluxos da SRS cobertos:** Fluxo básico + E1 do UC-15 (familiar).

**Valor entregue:** O familiar pede e acompanha os transportes do idoso.

## Capabilities

### New Capabilities
- `area-utente`

### Modified Capabilities
- (Nenhuma)

## Impact

- **Módulos (E5 2.3):** Perfis (associação familiar ↔ utente; PerfilUtenteService::podeVer com BR-09); Pedidos; IdentidadeAcesso (perfis familiar e utente); UI: Área do Utente (AreaUtenteController, layout móvel).
- **Rotas/endpoints:** GET /utente; GET /utente/u/{utente}; GET /utente/u/{utente}/pedidos/novo, POST …/resumo, POST /utente/u/{utente}/pedidos; GET /utente/u/{utente}/pedidos/{pedido}, POST …/cancelamento; GET /utente/u/{utente}/perfil, PUT /utente/u/{utente}/perfil.
