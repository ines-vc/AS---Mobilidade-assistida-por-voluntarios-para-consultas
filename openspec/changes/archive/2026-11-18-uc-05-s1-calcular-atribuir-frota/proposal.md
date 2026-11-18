# Proposal: UC-05.S1 - Calcular e Atribuir Voluntário (fluxo básico)

## Why

Atribuir manualmente cada pedido consome o tempo da IPSS e nem sempre escolhe o voluntário mais próximo. O UC-05.S1 cobre o fluxo básico do UC-05: o motor de matching atribui automaticamente cada pedido "Pendente de Triagem" ao voluntário com veículo próprio mais adequado, respeitando o grau de mobilidade.

## What Changes

- Motor de matching acionado pelo Gestor da IPSS (passo 1) para os pedidos "Pendente de Triagem".
- Filtro de compatibilidade (BR-02), disponibilidade e pontuação por distância à recolha (passos 2 a 4).
- Reserva do voluntário (missão "Atribuída"), notificação e pedido "Atribuído" (passos 5 e 6).

**Fluxos da SRS cobertos:** Fluxo básico do UC-05.

**Valor entregue (SRS 3.5):** O pedido é atribuído automaticamente a um voluntário com veículo próprio.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: novos requirements do slice UC-05.S1.

## Impact

- **Módulos (E5 2.3):** Matching (MatchingService); Pedidos; Missoes (criação da missão); Notificacoes; Infraestrutura/Mapas (MapsGateway + SimuladorMaps).
- **Endpoints/rotas:** GET /portal/matching e POST /portal/matching (web, Gestor da IPSS); POST /api/v1/matching/execucoes (API).
