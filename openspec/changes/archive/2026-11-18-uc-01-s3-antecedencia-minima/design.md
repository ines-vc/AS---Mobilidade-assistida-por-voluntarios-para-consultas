# Design: UC-01.S3 - Antecedência Inferior a 24 h (E1)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-01.S3.

## Módulos afetados (E5 2.3)

- Pedidos (regra BR-01)
- Notificacoes (alerta aos gestores)

## Endpoints e rotas (E5 3.1)

- POST /portal/pedidos/resumo (web)
- POST /portal/pedidos (web)

## ADR aplicáveis

- ADR-003
- ADR-006

## Decisions

- **Limite:** antecedência < 24 h → "Sob Validação da IPSS"; ≥ 24 h → "Pendente de Triagem" (o CT-01.5 com 25 h confirma o limite).
- **Alerta:** aviso no resumo antes de confirmar, mensagem no ecrã após o registo e notificação persistida para todos os utilizadores com perfil `gestor_ipss`.

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
