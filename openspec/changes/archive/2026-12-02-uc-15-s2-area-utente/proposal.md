# Proposal: UC-15.S2 - Área do Utente (CR-03)

## Why

Alguns utentes têm autonomia digital e querem tratar dos seus transportes. O CR-03 dá-lhes a mesma área do familiar, limitada aos seus próprios pedidos e perfil (UC-15, BR-09).

## What Changes

- Conta de utente ligada à ficha do utente (`users.utente_id`).
- A área `/utente` abre diretamente a página do próprio utente.

**Origem:** change request CR-03 — `docs/srs/CR-alteracoes-SRS.md`.

**Fluxos da SRS cobertos:** Fluxo básico do UC-15 (utente).

**Valor entregue:** O utente com autonomia digital trata dos seus transportes.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `area-utente`: novos requirements do slice UC-15.S2.

## Impact

- **Módulos (E5 2.3):** Perfis (BR-09 para o perfil utente); Pedidos; UI: Área do Utente.
- **Rotas/endpoints:** GET /utente (redireciona para /utente/u/{o seu id}); Restantes rotas /utente/u/{utente}/… do UC-15.S1.
