# Proposal: CR-01 - Cálculo automático da recolha e consultas recorrentes no UC-01

## Why

Implementa o pedido de alteração CR-01 — ver `docs/cr/CR-01.md` (SCRUM-43).

## What Changes

- **MODIFIED** `UC-01 Solicitar transporte assistido`: a hora de recolha passa a ser **calculada** (consulta − 15 min − tempo de viagem entre a morada do utente e a unidade de saúde, a 30 km/h, por excesso a 5 min) e só pode ser **antecipada**; sem localização da morada, é indicada à mão e o pedido fica "Sob Validação da IPSS". A consulta recorrente passa a fazer parte deste requirement, com a recolha calculada em cada ocorrência. Scenarios: CT-01.1, CT-01.2, CT-01.6 e CT-01.7 (mantêm o nome, com o resultado da nova regra), CT-01.8 a CT-01.10 (vindos do requirement removido) e CT-01.11, CT-01.12 (novos).
- **REMOVED** `UC-01 Pedido para consultas recorrentes`: criado com `ADDED` em 2026-12-02 (change `uc-01-s5-pedido-recorrente`), antes de o CR-01 estar registado; passa a integrar o requirement do UC-01.
- **MODIFIED** `UC-04 Cancelar pedido de transporte`: numa série, cancela-se só a ocorrência ou esta e as seguintes (CT-04.3); CT-04.1 mantém-se.

**Fluxos da SRS cobertos:** UC-01 passo 3 e A2, E2; UC-04 A1 — `docs/srs/E4b-SRS.md` (marcas [CR-01]).

**Valor entregue:** o requerente não tem de adivinhar a hora de recolha: o sistema calcula a que garante a chegada antes da consulta, em cada ocorrência de uma série.

## Capabilities

### New Capabilities
- (Nenhuma)

### Modified Capabilities
- `transporte-assistido`: requirements de UC-01 e UC-04 alterados pelo CR-01.

## Impact

- **Módulos (E5 2.3):** Pedidos (`PedidoService::recolha`, `cancelarSerie`; `recolha_origem`, `motivo_validacao`); Infraestrutura/Mapas (distância morada → unidade); IntegracaoSaude (coordenadas da unidade).
- **Rotas:** sem rotas novas; `POST /portal/pedidos/{id}/cancelamento` e o equivalente em `/utente` aceitam `ambito = esta | seguintes`.
- **Testes alterados:** CT-01.1, CT-01.6, CT-01.7, CT-01.8 (Pest e Playwright); novos CT-01.11, CT-01.12, CT-04.3.
