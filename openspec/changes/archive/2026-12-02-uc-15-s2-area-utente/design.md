# Design: UC-15.S2 - Área do Utente (CR-03)

## Context

Ver `proposal.md` e `docs/srs/CR-alteracoes-SRS.md`. Arquitetura geral em `docs/design/E5-Desenho.md`.

## Módulos afetados (E5 2.3)

- Perfis (BR-09 para o perfil utente)
- Pedidos
- UI: Área do Utente

## Endpoints e rotas

- GET /utente (redireciona para /utente/u/{o seu id})
- Restantes rotas /utente/u/{utente}/… do UC-15.S1

## ADR aplicáveis

- ADR-004
- ADR-007

## Decisions

- **Acesso:** o utente só vê o seu `utente_id`; qualquer outro devolve 403.
- **Seeders:** conta `benedita@mobiassiste.pt` ligada à ficha da Benedita Sousa.

## Risks / Trade-offs

- As regras deste change request têm de constar na E4b-SRS antes do arquivo.
