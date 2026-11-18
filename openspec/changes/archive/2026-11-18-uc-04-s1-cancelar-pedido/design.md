# Design: UC-04.S1 - Cancelar Pedido de Transporte (fluxo básico)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-04.S1.

## Módulos afetados (E5 2.3)

- Pedidos (PedidoService::cancelar)
- Missoes (cancelar missão e disponibilidade)
- Notificacoes

## Endpoints e rotas (E5 3.1)

- POST /portal/pedidos/{id}/cancelamento (web)

## ADR aplicáveis

- ADR-003
- ADR-006

## Decisions

- **Estados canceláveis:** "Pendente de Triagem", "Sob Validação da IPSS" e "Atribuído".
- **Hora da viagem:** a data/hora da consulta é a referência para o prazo de cancelamento.
- **Libertação:** a missão passa a "Cancelada"; a disponibilidade de um voluntário só considera missões ativas, por isso volta a ficar disponível nesse horário.

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
