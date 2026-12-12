# Proposal: UC-06.S1 - Definir a Disponibilidade da Frota de Parceiros

## Why

As carrinhas adaptadas de Municípios, IPSS e Bombeiros só podem ser usadas pelo matching (UC-05.S2) quando se sabe em que dias e horas estão disponíveis. Hoje essa informação não existe no sistema. O UC-06.S1 cobre o fluxo básico do UC-06 (SRS 3.4.6): o Gestor da IPSS define os períodos de disponibilidade de cada viatura.

## What Changes

- Catálogo das viaturas adaptadas dos parceiros (`/portal/frota`, só Gestor da IPSS).
- Definição de períodos de disponibilidade (dia, hora de início e de fim) e calendário de cada viatura.
- `FrotaService::estaDisponivel` para o matching (UC-05.S2) consultar.

**Fluxos da SRS cobertos:** fluxo básico do UC-06.

**Valor entregue:** o gestor define a disponibilidade das viaturas dos parceiros.

## Capabilities

### New Capabilities
- `frota-parceiros`

### Modified Capabilities
- (Nenhuma)

## Impact

- **Módulos (E5 2.3):** FrotaParceiros (novo: `ViaturaAdaptada`, `PeriodoViatura`, `FrotaService`, `FrotaController`); IdentidadeAcesso (perfil gestor_ipss).
- **Rotas:** `GET /portal/frota`, `POST /portal/frota/{viatura}/disponibilidades` (web; sem endpoints novos na API).
