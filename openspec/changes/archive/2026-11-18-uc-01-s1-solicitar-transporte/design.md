# Design: UC-01.S1 - Solicitar Transporte Assistido (fluxo básico)

## Context

Ver `proposal.md`. Arquitetura geral em `docs/design/E5-Desenho.md`; este documento regista apenas as decisões do slice UC-01.S1.

## Módulos afetados (E5 2.3)

- Pedidos (PedidoService, PedidoController)
- Perfis (Utente, Ipss — elegibilidade BR-03)
- IntegracaoSaude (UnidadeSaude — destino)
- Notificacoes (confirmação ao ator)
- IdentidadeAcesso (login e perfis)

## Endpoints e rotas (E5 3.1)

- GET /portal/pedidos/novo?utente={id} — formulário (web)
- POST /portal/pedidos/resumo — validação e resumo (web)
- POST /portal/pedidos — registo e confirmação (web)
- GET /portal/pedidos/{id} — confirmação/detalhe (web)

## ADR aplicáveis

- ADR-001 (Laravel + Pest)
- ADR-003 (Portal renderizado no servidor chama os serviços)
- ADR-004 (área /portal)
- ADR-007 (ponto de recolha e condicionantes cifrados)

## Decisions

- **Elegibilidade (BR-03):** o utente é elegível se estiver associado a uma IPSS parceira (`utentes.ipss_id` → `ipss.parceira = true`). Caso contrário o pedido é recusado com mensagem.
- **Antecedência (BR-01):** calculada no servidor entre o momento da submissão e a data/hora da consulta; ≥ 24 h → "Pendente de Triagem". Datas no passado são recusadas.
- **Datas:** o formulário recebe data/hora em Europe/Lisbon; a BD guarda em UTC.
- **Confirmação:** mensagem no ecrã do pedido registado e notificação persistida para o autor (ADR-006).
- **Autenticação:** Utilizadores de teste por perfil, criados pelos seeders, com login por email e password (decisão do grupo, 2026-11-18).

## Risks / Trade-offs

- As regras decididas pelo grupo durante a implementação devem ser registadas também na SRS.
