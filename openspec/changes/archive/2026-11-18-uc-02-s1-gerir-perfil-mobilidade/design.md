# Design: UC-02.S1 - Gerir Perfil do Utente e Mobilidade (fluxo básico)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-02.S1.

## Módulos afetados (E5 2.3)

- Perfis (Utente, PerfilUtenteService, UtenteController)
- IdentidadeAcesso

## Endpoints e rotas (E5 3.1)

- GET /portal/utentes (web)
- GET /portal/utentes/{id} (web)
- GET /portal/utentes/{id}/perfil/editar (web)
- PUT /portal/utentes/{id}/perfil (web)

## ADR aplicáveis

- ADR-003
- ADR-004
- ADR-007 (condicionantes e morada cifradas)

## Decisions

- **Grau de mobilidade:** valores fechados `ligeira`, `moderada`, `severa`; as condicionantes são texto livre (ex.: "cadeira de rodas não dobrável, requer rampa").
- **BR-02:** só o grau `severa` obriga a viatura adaptada (decisão do grupo, 2026-11-18); o perfil apenas regista o grau, a regra aplica-se no UC-05.

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
