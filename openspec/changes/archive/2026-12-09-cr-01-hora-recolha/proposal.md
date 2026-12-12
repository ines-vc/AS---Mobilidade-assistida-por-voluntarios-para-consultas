# Proposal: CR-01 - Hora de recolha (UC-01.S4)

## Why

Implementa o pedido de alteração CR-01 — ver `docs/cr/CR-01.md`.

## What Changes

- **MODIFIED** `UC-01 Solicitar transporte assistido`: o passo 3 passa a incluir a hora de recolha (BR-07); o CT-01.1 passa a indicar a recolha às 09:45; os scenarios CT-01.6 e CT-01.7 passam a fazer parte deste requirement.
- **MODIFIED** `UC-04 Cancelamento tardio`: o prazo de 2 h conta a partir da hora de recolha (hora da viagem, BR-07); CT-04.2 com recolha daqui a 1 hora e consulta daqui a 2 horas.
- **REMOVED** `UC-01 Hora de recolha`: requirement provisório (change `uc-01-s4-hora-recolha`, sem PR) integrado no requirement do UC-01.

**Fluxos da SRS cobertos:** UC-01 fluxo básico (passo 3) e E2; UC-04 E1 — `docs/srs/E4b-SRS.md` (marcas [CR-01]).

**Valor entregue:** o voluntário sabe a que horas recolher o utente e o prazo de cancelamento tardio reflete a viagem real.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: requirements de UC-01 e UC-04 alterados pelo CR-01.

## Impact

- **Módulos (E5 2.3):** Pedidos (`PedidoService::validar`, `PedidoService::cancelar`, `PedidoTransporte::horaViagem`); Missoes (App do Voluntário mostra a recolha).
- **Rotas:** `POST /portal/pedidos/resumo`, `POST /portal/pedidos`, `POST /portal/pedidos/{id}/cancelamento` (e equivalentes em `/utente`). Sem endpoints novos.
- **Testes alterados:** CT-01.1 e CT-04.2 (Pest e Playwright); novos: CT-01.6 e CT-01.7 em Playwright.
