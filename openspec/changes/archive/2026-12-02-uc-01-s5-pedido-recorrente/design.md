# Design: UC-01.S5 - Pedido para Consultas Recorrentes (A2) (CR-02)

## Context

Ver `proposal.md` e `docs/srs/CR-alteracoes-SRS.md`. Arquitetura geral em `docs/design/E5-Desenho.md`.

## Módulos afetados (E5 2.3)

- Pedidos (PedidoService::ocorrencias, PedidoService::submeter)
- Notificacoes

## Endpoints e rotas

- POST /portal/pedidos/resumo e POST /portal/pedidos (web)
- POST /utente/u/{utente}/pedidos/resumo e POST /utente/u/{utente}/pedidos (web, UC-15)

## ADR aplicáveis

- ADR-003

## Decisions

- **Ocorrências (BR-08):** semanal +7 dias, quinzenal +14 dias, mensal no mesmo dia do mês (último dia do mês quando o dia não existe); data-limite incluída e no máximo 12 meses após a primeira consulta.
- **Série:** os pedidos partilham `serie_id` (UUID), `periodicidade` e `serie_fim`; cada ocorrência tem estado, matching e cancelamento próprios.
- **Nº de consulta:** todas as ocorrências usam o nº indicado; o UC-11 continua a funcionar porque só uma ocorrência fica "Em Consulta" de cada vez.
- **Estado:** BR-01 aplicada a cada ocorrência (só a primeira pode ficar "Sob Validação da IPSS").

## Risks / Trade-offs

- As regras deste change request têm de constar na E4b-SRS antes do arquivo.
