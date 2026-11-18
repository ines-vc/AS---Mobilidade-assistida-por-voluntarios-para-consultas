# Proposal: UC-11.S1 - Receber Alerta B2B de Fim de Consulta (fluxo básico)

## Why

O voluntário perde tempo na sala de espera sem saber quando a consulta acaba. O UC-11.S1 cobre o fluxo básico do UC-11: o sistema hospitalar envia um evento de fim de consulta e o voluntário é avisado de imediato, com a rota de regresso.

## What Changes

- Webhook B2B autenticado por HMAC para eventos de fim de consulta (passos 2 e 3).
- Correlação do evento com a missão pelo nº da consulta, notificação ao voluntário com a rota de regresso e registo dos carimbos temporais (passos 4 a 6).
- Simulador do sistema hospitalar (comando artisan) para testes e demonstração.

**Fluxos da SRS cobertos:** Fluxo básico do UC-11.

**Valor entregue (SRS 3.5):** O voluntário é avisado do fim da consulta sem ficar à espera.

## Capabilities

### New Capabilities
- `integracao-hospitalar-b2b`

### Modified Capabilities
- (Nenhuma)

## Impact

- **Módulos (E5 2.3):** IntegracaoSaude (EventoHospitalarService, HospitalWebhookController, simulador); Missoes (registarFimConsulta); Notificacoes; Infraestrutura/Mapas (URL da rota de regresso).
- **Endpoints/rotas:** POST /api/v1/b2b/hospital/eventos; GET /api/v1/notificacoes?desde={timestamp}.
