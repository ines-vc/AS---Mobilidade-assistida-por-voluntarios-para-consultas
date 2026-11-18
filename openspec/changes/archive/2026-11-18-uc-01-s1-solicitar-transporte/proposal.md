# Proposal: UC-01.S1 - Solicitar Transporte Assistido (fluxo básico)

## Why

Os técnicos sociais dos lares precisam de agendar transporte acompanhado para as consultas dos utentes a seu cargo, sem telefonemas nem papel. O UC-01.S1 cobre o fluxo básico do UC-01 (passos 1 a 6): o pedido com pelo menos 24 h de antecedência fica registado em "Pendente de Triagem", pronto para o matching (UC-05).

## What Changes

- Formulário de pedido de transporte no Portal (data, hora, unidade de saúde, nº da consulta, ponto de recolha e condicionantes) com resumo antes da confirmação (passos 3 a 5).
- Validação da elegibilidade social do utente (BR-03) e da antecedência mínima de 24 h (BR-01).
- Registo do pedido em "Pendente de Triagem" e confirmação ao ator (passo 6), em menos de 2 s (RNF-02).

**Fluxos da SRS cobertos:** Fluxo básico do UC-01.

**Valor entregue (SRS 3.5):** O técnico social agenda um transporte com pelo menos 24 h de antecedência e recebe a confirmação de imediato.

## Capabilities

### New Capabilities
- `transporte-assistido`

### Modified Capabilities
- (Nenhuma)

## Impact

- **Módulos (E5 2.3):** Pedidos (PedidoService, PedidoController); Perfis (Utente, Ipss — elegibilidade BR-03); IntegracaoSaude (UnidadeSaude — destino); Notificacoes (confirmação ao ator); IdentidadeAcesso (login e perfis).
- **Endpoints/rotas:** GET /portal/pedidos/novo?utente={id}; POST /portal/pedidos/resumo; POST /portal/pedidos; GET /portal/pedidos/{id}.
