# Design: UC-08.S1 - Realizar Missão de Transporte (fluxo básico)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-08.S1.

## Módulos afetados (E5 2.3)

- Missoes (MissaoService, máquina de estados)
- BancoTempo (BancoTempoService)
- Notificacoes
- IdentidadeAcesso (token Sanctum da App)

## Endpoints e rotas (E5 3.1)

- GET /voluntario (web, App do Voluntário)
- GET /api/v1/missoes?voluntario=me
- POST /api/v1/missoes/{id}/aceitacao
- POST /api/v1/missoes/{id}/checkins {etapa: recolha|chegada|regresso}
- POST /api/v1/missoes/{id}/conclusao
- GET /api/v1/notificacoes?desde={timestamp}

## ADR aplicáveis

- ADR-003 (a App usa a API)
- ADR-004 (PWA mobile-first)
- ADR-006 (polling de notificações)

## Decisions

- **Tempo creditado (BR-04):** conta do check-in de recolha à conclusão da missão (decisão do grupo, 2026-11-18), arredondado por excesso a múltiplos de 15 min.
- **Idempotência:** um movimento do Banco de Tempo por missão (`missao_id` único).
- **Transições:** validadas no servidor; uma transição fora de ordem devolve 422.
- **3 toques (RNF-03):** o cartão da missão no ecrã inicial da App tem o botão da próxima etapa; aceitar é 1 toque. A contagem real de toques fica para os testes Playwright (Iteração 5).
- **Autenticação da App:** token Sanctum criado no login do voluntário e usado pelo JavaScript da PWA.

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
