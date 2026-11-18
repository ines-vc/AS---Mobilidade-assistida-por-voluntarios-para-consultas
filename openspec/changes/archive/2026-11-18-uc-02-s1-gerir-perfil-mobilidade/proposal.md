# Proposal: UC-02.S1 - Gerir Perfil do Utente e Mobilidade (fluxo básico)

## Why

O matching (UC-05) só escolhe bem o transporte se souber o grau de mobilidade e as condicionantes de cada utente. O UC-02.S1 permite ao técnico social registar e atualizar esse perfil.

## What Changes

- Ecrã de perfil do utente com grau de mobilidade (ligeira, moderada, severa), condicionantes e morada de recolha.
- Edição e gravação do perfil, visível na consulta seguinte do perfil.

**Fluxos da SRS cobertos:** Fluxo básico do UC-02.

**Valor entregue (SRS 3.5):** O perfil de mobilidade do utente fica registado para o matching.

## Capabilities

### New Capabilities
- `perfil-utente`

### Modified Capabilities
- (Nenhuma)

## Impact

- **Módulos (E5 2.3):** Perfis (Utente, PerfilUtenteService, UtenteController); IdentidadeAcesso.
- **Endpoints/rotas:** GET /portal/utentes (web); GET /portal/utentes/{id} (web); GET /portal/utentes/{id}/perfil/editar (web); PUT /portal/utentes/{id}/perfil (web).
