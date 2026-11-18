# ADR-006: Notificações persistidas com polling no 1.º incremento

- **Estado:** Proposto (2026-11-18)
- **Requisitos relacionados:** RNF-04 (< 3 s), BR-05

## Contexto
O voluntário deve ser avisado do fim da consulta quase de imediato (RNF-04) e também quando lhe é atribuída uma missão. A App é uma PWA (ADR-004) e a rede móvel nos hospitais é instável.

## Decisão
- Todas as notificações são **persistidas** (tabela `notificacoes`) pelo módulo Notificações.
- No 1.º incremento, a App do Voluntário consulta `GET /api/v1/notificacoes?desde=…` a cada **1 s** enquanto está aberta.
- Evolução prevista: WebSockets (Laravel Reverb) e Web Push através do `PushGateway` (ADR-005), sem alterar o contrato do módulo.

## Alternativas consideradas
- **WebSockets desde o início:** latência mínima, mas mais um servidor para gerir e testar.
- **Push nativo (FCM/APNs):** exige app nativa (rejeitada no ADR-004).

## Consequências
- (+) Simples e testável: o teste do CT-11.2 mede o tempo entre o webhook e a disponibilidade da notificação na API.
- (+) Tolerante a falhas de rede: a notificação fica guardada e aparece quando a App volta a ligar-se.
- (−) Mais pedidos ao servidor; aceitável à escala de uma IPSS e resolvido com WebSockets mais tarde.
- (−) Com a App fechada, só há aviso quando entrar o Web Push.
