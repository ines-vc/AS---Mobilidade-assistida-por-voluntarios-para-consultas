# Design: UC-06.S1 - Definir a Disponibilidade da Frota de Parceiros

## Context

Ver `proposal.md` e `docs/srs/E4b-SRS.md` (UC-06, CT-06.1). Arquitetura em `assets/E5-Desenho.md`.

## Módulos afetados (E5 2.3)

- FrotaParceiros (passa de "futuro" a 2.º incremento).

## Endpoints e rotas

- `GET /portal/frota` — catálogo e calendário (Gestor da IPSS).
- `POST /portal/frota/{viatura}/disponibilidades` — `{data, hora_inicio, hora_fim}` em hora local.

## ADR aplicáveis

- ADR-003 (Portal renderizado no servidor), ADR-007 (acesso por perfil), ADR-002 (testes).

## Decisions

- **Modelo:** `viaturas_adaptadas` (parceiro, matrícula, descrição, coordenadas da base) e `periodos_viatura` (tipo `disponivel` | `manutencao`, início e fim em UTC). O tipo `manutencao` é usado no UC-06.S2.
- **Disponível num intervalo:** existe um período `disponivel` que cobre o intervalo inteiro.
- **Catálogo:** as viaturas são registadas pela IPSS (seeders no incremento: carrinha AA-11-22 da Câmara Municipal de Aveiro).

## Risks / Trade-offs

- Sem recorrência de disponibilidades (ex.: todas as segundas): cada dia é definido à parte.
