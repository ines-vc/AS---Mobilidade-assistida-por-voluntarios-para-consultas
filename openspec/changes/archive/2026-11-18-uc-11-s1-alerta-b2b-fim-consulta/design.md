# Design: UC-11.S1 - Receber Alerta B2B de Fim de Consulta (fluxo básico)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-11.S1.

## Módulos afetados (E5 2.3)

- IntegracaoSaude (EventoHospitalarService, HospitalWebhookController, simulador)
- Missoes (registarFimConsulta)
- Notificacoes
- Infraestrutura/Mapas (URL da rota de regresso)

## Endpoints e rotas (E5 3.1)

- POST /api/v1/b2b/hospital/eventos
- GET /api/v1/notificacoes?desde={timestamp}

## ADR aplicáveis

- ADR-003
- ADR-005 (simulador do sistema hospitalar)
- ADR-006 (notificação persistida + polling)
- ADR-007 (o hospital só envia o nº da consulta)

## Decisions

- **Autenticação:** cabeçalhos `X-Unidade-Id` e `X-Assinatura = hex(HMAC-SHA256(segredo da unidade, corpo))`; assinatura inválida → 401 sem alterar dados.
- **Correlação:** missão em "Em Consulta" cujo pedido tem o nº de consulta do evento e a mesma unidade de saúde; sem missão → 404.
- **Idempotência:** `id_evento` único por unidade; um reenvio devolve 202 sem nova notificação.
- **Carimbos (BR-05):** `fim_consulta_em` (hora do evento no hospital) e `alerta_regresso_em` (hora da notificação ao voluntário).
- **Rota de regresso:** ligação de navegação gerada pelo `MapsGateway` (unidade de saúde → ponto de recolha).

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
