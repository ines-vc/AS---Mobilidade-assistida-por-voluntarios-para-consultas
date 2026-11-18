# Proposal: UC-08.S1 - Realizar Missão de Transporte (fluxo básico)

## Why

O voluntário precisa de registar cada etapa da missão de forma simples, no telemóvel, e de ver reconhecido o tempo que dedicou. O UC-08.S1 cobre o fluxo básico do UC-08: aceitação, recolha, chegada, regresso, encerramento e creditação das horas no Banco de Tempo.

## What Changes

- App do Voluntário (PWA) com as missões atribuídas e um botão por etapa (aceitar, recolha, chegada, regresso, concluir).
- Máquina de estados da missão: Atribuída → Aceite → Em Recolha → Em Consulta → Em Regresso → Concluída.
- Crédito automático no Banco de Tempo arredondado por excesso a blocos de 15 min (BR-04).

**Fluxos da SRS cobertos:** Fluxo básico do UC-08.

**Valor entregue (SRS 3.5):** O voluntário faz a missão completa e recebe as horas.

## Capabilities

### New Capabilities
- `execucao-missao`

### Modified Capabilities
- (Nenhuma)

## Impact

- **Módulos (E5 2.3):** Missoes (MissaoService, máquina de estados); BancoTempo (BancoTempoService); Notificacoes; IdentidadeAcesso (token Sanctum da App).
- **Endpoints/rotas:** GET /voluntario (web, App do Voluntário); GET /api/v1/missoes?voluntario=me; POST /api/v1/missoes/{id}/aceitacao; POST /api/v1/missoes/{id}/checkins {etapa: recolha|chegada|regresso}; POST /api/v1/missoes/{id}/conclusao; GET /api/v1/notificacoes?desde={timestamp}.
