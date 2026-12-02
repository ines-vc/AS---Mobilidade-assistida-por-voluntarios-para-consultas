# Design: UC-15.S1 - Área do Familiar/Cuidador (CR-03)

## Context

Ver `proposal.md` e `docs/srs/CR-alteracoes-SRS.md`. Arquitetura geral em `docs/design/E5-Desenho.md`.

## Módulos afetados (E5 2.3)

- Perfis (associação familiar ↔ utente; PerfilUtenteService::podeVer com BR-09)
- Pedidos
- IdentidadeAcesso (perfis familiar e utente)
- UI: Área do Utente (AreaUtenteController, layout móvel)

## Endpoints e rotas

- GET /utente
- GET /utente/u/{utente}
- GET /utente/u/{utente}/pedidos/novo, POST …/resumo, POST /utente/u/{utente}/pedidos
- GET /utente/u/{utente}/pedidos/{pedido}, POST …/cancelamento
- GET /utente/u/{utente}/perfil, PUT /utente/u/{utente}/perfil

## ADR aplicáveis

- ADR-003 (rotas web renderizadas no servidor)
- ADR-004 (área /utente mobile-first, instalável como PWA)
- ADR-007 (acesso por perfil)

## Decisions

- **Associação:** feita pela IPSS; no incremento, pelos *seeders* (Joana Sousa ↔ Benedita Sousa).
- **Canal:** pedidos feitos na área do utente ficam com o canal "app".
- **Reutilização:** os serviços e as validações são os do Portal (UC-01 a UC-04); só as vistas são próprias (letra grande, um passo por ecrã).

## Risks / Trade-offs

- As regras deste change request têm de constar na E4b-SRS antes do arquivo.
