# Design: UC-02.S2 - Cancelar Alteração e Validar Perfil (A1 + E1)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-02.S2.

## Módulos afetados (E5 2.3)

- Perfis

## Endpoints e rotas (E5 3.1)

- GET /portal/utentes/{id}/perfil/editar (web)
- PUT /portal/utentes/{id}/perfil (web)

## ADR aplicáveis

- ADR-003

## Decisions

- **Cancelar:** é uma ligação de volta ao perfil, sem pedido de gravação; o servidor não recebe as alterações.
- **Obrigatórios:** grau de mobilidade e morada de recolha; a mensagem de erro aparece junto ao campo (`data-testid="erro-morada_recolha"`).

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
