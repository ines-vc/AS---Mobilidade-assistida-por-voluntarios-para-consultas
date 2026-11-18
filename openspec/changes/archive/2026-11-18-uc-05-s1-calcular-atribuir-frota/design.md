# Design: UC-05.S1 - Calcular e Atribuir Voluntário (fluxo básico)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-05.S1.

## Módulos afetados (E5 2.3)

- Matching (MatchingService)
- Pedidos
- Missoes (criação da missão)
- Notificacoes
- Infraestrutura/Mapas (MapsGateway + SimuladorMaps)

## Endpoints e rotas (E5 3.1)

- GET /portal/matching e POST /portal/matching (web, Gestor da IPSS)
- POST /api/v1/matching/execucoes (API)

## ADR aplicáveis

- ADR-003 (matching síncrono quando acionado)
- ADR-005 (distâncias pelo simulador de mapas)
- ADR-006

## Decisions

- **Elegíveis:** voluntários autorizados, marcados como disponíveis e sem missão ativa a menos de 4 h da consulta.
- **BR-02:** utentes com grau `severa` só podem ter viatura adaptada; no 1.º incremento não há frota adaptada (UC-05.S2, épico #2), por isso esses pedidos ficam "Pendente de Triagem".
- **Pontuação:** menor distância (km) entre o voluntário e o ponto de recolha, calculada pelo `MapsGateway` (Haversine no simulador). Pesos adicionais (histórico, pontualidade) ficam para incrementos seguintes.
- **Execução:** síncrona, pedido a pedido, sem chamadas externas no cálculo (RNF-01).

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
