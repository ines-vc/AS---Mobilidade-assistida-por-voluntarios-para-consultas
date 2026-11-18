# Design: UC-03.S2 - Filtrar Pedidos e Histórico Vazio (A1 + E1)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-03.S2.

## Módulos afetados (E5 2.3)

- Pedidos

## Endpoints e rotas (E5 3.1)

- GET /portal/utentes/{id}/pedidos?estado={estado} (web)

## ADR aplicáveis

- ADR-003

## Decisions

- **Filtro:** parâmetro `estado` na query string; valores aceites são os estados do pedido.
- **Filtro sem resultados:** mensagem própria ("Não existem pedidos com o estado …"), distinta da mensagem de histórico vazio.

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
