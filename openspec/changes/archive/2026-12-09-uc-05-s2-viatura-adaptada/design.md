# Design: UC-05.S2 - Viatura Adaptada e Regras de Seleção (BR-10)

## Context

Ver `proposal.md`, `docs/srs/E4b-SRS.md` (UC-05, BR-02, BR-10, CT-05.4 a CT-05.7) e a issue MOBI-03.

## Módulos afetados (E5 2.3)

- Matching, Missoes, FrotaParceiros, Notificacoes; Infraestrutura/Mapas (distâncias).

## Endpoints e rotas

- `POST /portal/matching` (web) e `POST /api/v1/matching/execucoes` (API): cada atribuição passa a indicar `recurso` (nome do voluntário ou da viatura) e `tipo_recurso` (`voluntario` | `viatura`); `voluntario` mantém-se por compatibilidade.

## ADR aplicáveis

- ADR-003 (matching síncrono), ADR-005 (distâncias pelo simulador de mapas), ADR-006, ADR-002 (testes). Sem ADR novo.

## Decisions

- **Exclusão (BR-10 1):** voluntários não autorizados ou não disponíveis; incompatíveis com a mobilidade (severa → só `tipo_veiculo = adaptado` ou viatura adaptada; BR-02); viaturas inativas, sem disponibilidade que cubra a janela ou em manutenção (UC-06); recursos com missão ativa cuja janela se sobreponha.
- **Ordenação (BR-10 2):** distância ao ponto de recolha, em km com 2 casas decimais, calculada pelo `MapsGateway` (coordenadas do voluntário ou da base da viatura).
- **Desempate (BR-10 3):** menos missões concluídas nos últimos 30 dias; depois voluntário antes de viatura; depois o identificador mais baixo. Nenhum peso numérico: a ordem é lexicográfica.
- **Janela reservada:** `[recolha, consulta + 2 h]` (`MissaoService::janela`); pedidos sem hora de recolha usam consulta − 45 min.
- **Concorrência:** os pedidos são processados por ordem da consulta, com o pedido bloqueado (`lockForUpdate`) na transação; o primeiro reserva o recurso e, para o seguinte, esse recurso deixa de ser elegível (CT-05.5).
- **Viatura sem app:** a reserva é notificada aos gestores da IPSS, que contactam o parceiro.

## Risks / Trade-offs

- A distância é em linha reta (simulador); com o serviço de mapas real pode mudar a ordem de recursos próximos.
