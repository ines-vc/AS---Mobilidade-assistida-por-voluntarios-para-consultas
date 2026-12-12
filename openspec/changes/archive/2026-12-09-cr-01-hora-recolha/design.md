# Design: CR-01 - Hora de recolha

## Context

Registo do pedido: `docs/cr/CR-01.md`. A implementação foi antecipada no `main` (commit `9e872e8`); esta change consolida a especificação com MODIFIED e atualiza os testes afetados.

## Módulos afetados (E5 2.3)

- Pedidos: `pedidos_transporte.data_hora_recolha` (UTC); validação BR-07 em `PedidoService::validar`; `PedidoService::cancelar` usa `PedidoTransporte::horaViagem()` (recolha, ou consulta em pedidos anteriores ao CR).
- Missoes: o cartão da missão na App do Voluntário mostra "Recolha às HH:MM".

## Endpoints e rotas

- Sem endpoints novos na API; rotas web do Portal e da área do utente já existentes.

## ADR aplicáveis

- ADR-003, ADR-004; ADR-002 (testes Playwright do CR). Sem desvio à arquitetura: não há ADR novo.

## Decisions

- **Requirement único para o UC-01:** os scenarios CT-01.6 e CT-01.7 passam para o requirement do UC-01 e o requirement provisório "UC-01 Hora de recolha" é removido, para que a spec descreva o UC-01 num só bloco.
- **Pedidos antigos sem recolha:** `horaViagem()` usa a hora da consulta, mantendo o comportamento anterior.

## Risks / Trade-offs

- A implementação entrou no `main` antes do PR; o PR desta change é a revisão formal do CR-01.
