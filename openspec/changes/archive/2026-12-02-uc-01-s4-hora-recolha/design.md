# Design: UC-01.S4 - Indicar a Hora de Recolha (CR-01)

## Context

Ver `proposal.md` e `docs/srs/CR-alteracoes-SRS.md`. Arquitetura geral em `docs/design/E5-Desenho.md`.

## Módulos afetados (E5 2.3)

- Pedidos (PedidoService::validar, PedidoTransporte.data_hora_recolha)
- Missoes (App do Voluntário mostra a recolha)

## Endpoints e rotas

- POST /portal/pedidos/resumo e POST /portal/pedidos (web)
- POST /utente/u/{utente}/pedidos/resumo e POST /utente/u/{utente}/pedidos (web, UC-15)

## ADR aplicáveis

- ADR-003
- ADR-004

## Decisions

- **Armazenamento:** `pedidos_transporte.data_hora_recolha` em UTC; o formulário recebe só a hora (o dia é o da consulta).
- **BR-07:** recolha estritamente anterior à consulta; a mensagem de erro aparece junto ao campo.
- **Cancelamento tardio:** a "viagem" do CT-04.2 passa a ser a hora de recolha (BR-07).

## Risks / Trade-offs

- As regras deste change request têm de constar na E4b-SRS antes do arquivo.
