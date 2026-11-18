# Proposal: UC-02.S2 - Cancelar Alteração e Validar Perfil (A1 + E1)

## Why

Um perfil corrompido leva o matching a atribuir o transporte errado. O UC-02.S2 garante que alterações canceladas não são guardadas e que campos obrigatórios em falta impedem a gravação.

## What Changes

- Botão "Cancelar" na edição do perfil que descarta as alterações (A1).
- Validação dos campos obrigatórios com indicação do campo em falta (E1).

**Fluxos da SRS cobertos:** Fluxo básico + A1 + E1 do UC-02.

**Valor entregue (SRS 3.5):** Alterações canceladas ou com campos inválidos não corrompem o perfil.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `perfil-utente`: novos requirements do slice UC-02.S2.

## Impact

- **Módulos (E5 2.3):** Perfis.
- **Endpoints/rotas:** GET /portal/utentes/{id}/perfil/editar (web); PUT /portal/utentes/{id}/perfil (web).
