# Design: UC-01.S2 - Solicitar Transporte por Canal Assistido (A1)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-01.S2.

## Módulos afetados (E5 2.3)

- Pedidos (canal e autor do pedido)
- Perfis (elegibilidade BR-03)
- IdentidadeAcesso (perfil operador_ipss)

## Endpoints e rotas (E5 3.1)

- GET /portal/pedidos/novo?utente={id} (web)
- POST /portal/pedidos/resumo (web)
- POST /portal/pedidos (web)

## ADR aplicáveis

- ADR-003
- ADR-004
- ADR-007

## Decisions

- **Canal:** derivado do perfil de quem submete — `operador_ipss` → "assistido"; restantes perfis → "portal". Evita um campo que o operador se possa esquecer de marcar.
- **Visibilidade:** o operador da IPSS promotora vê todos os utentes elegíveis; o técnico social só vê os utentes da sua IPSS.

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
