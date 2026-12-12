# Design: UC-06.S2 - Manutenção e Conflitos de Horário

## Context

Ver `proposal.md` e `docs/srs/E4b-SRS.md` (UC-06 A1/E1, CT-06.2, CT-06.3).

## Módulos afetados (E5 2.3)

- FrotaParceiros.

## Endpoints e rotas

- `POST /portal/frota/{viatura}/bloqueios` — `{data, motivo}` (dia inteiro) ou `{data, hora_inicio, hora_fim, motivo}`.
- `GET /portal/frota?verificar_data=AAAA-MM-DD&verificar_hora=HH:MM` — estado de cada viatura nesse momento.

## ADR aplicáveis

- ADR-003, ADR-007, ADR-002.

## Decisions

- **Bloqueio:** período `manutencao` em `periodos_viatura`; prevalece sobre a disponibilidade (estado "Em manutenção").
- **Conflito (E1):** só entre períodos `disponivel` da mesma viatura que se sobreponham (`inicio < fim_novo` e `fim > inicio_novo`); períodos encostados (ex.: 08:00–12:00 e 12:00–18:00) não são conflito.
- **Estado num momento:** "Em manutenção", "Disponível" ou "Sem disponibilidade".

## Risks / Trade-offs

- Um bloqueio não cancela missões já atribuídas à viatura nesse período; o gestor tem de as reatribuir (fora do âmbito).
