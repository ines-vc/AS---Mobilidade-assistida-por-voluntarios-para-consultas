# Proposal: UC-06.S2 - Manutenção e Conflitos de Horário (A1 + E1)

## Why

Uma carrinha em manutenção não pode ser atribuída, mesmo que tenha disponibilidade definida, e dois períodos sobrepostos tornam o calendário ambíguo. O UC-06.S2 cobre o fluxo alternativo A1 (bloqueio para manutenção) e o de exceção E1 (conflito de horários) do UC-06 (SRS 3.4.6).

## What Changes

- Bloqueio de uma viatura para manutenção num dia (ou intervalo), com motivo (A1).
- Recusa de uma disponibilidade que se sobreponha a outra da mesma viatura, indicando o período em conflito (E1).
- Verificação da disponibilidade num dia e hora no ecrã da frota; `FrotaService::estaDisponivel` passa a excluir os bloqueios.

**Fluxos da SRS cobertos:** fluxo básico + A1 + E1 do UC-06.

**Valor entregue:** viaturas em manutenção ficam bloqueadas e conflitos de horário são detetados.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `frota-parceiros`: novo requirement do slice UC-06.S2.

## Impact

- **Módulos (E5 2.3):** FrotaParceiros (`FrotaService::bloquearManutencao`, `FrotaService::estado`, deteção de conflitos).
- **Rotas:** `POST /portal/frota/{viatura}/bloqueios`; `GET /portal/frota?verificar_data=&verificar_hora=` (web).
