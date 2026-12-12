# Tasks: UC-05.S2 - Viatura Adaptada e Regras de Seleção (MOBI-03)

## 1. Backend

- [x] 1.1 Migration: `missoes.voluntario_id` opcional e `missoes.viatura_id`; `Missao::recursoNome`.
- [x] 1.2 `MissaoService::janela`, `ocupadoNaJanela` e `concluidasUltimos30Dias` (BR-10).
- [x] 1.3 `MatchingService::elegiveis` (exclusão), ordenação e desempate; viaturas adaptadas para mobilidade severa; notificação ao gestor.

## 2. Frontend

- [x] 2.1 Resultado do matching, detalhe do pedido e área do utente mostram o recurso (voluntário ou viatura).

## 3. Testes (um por scenario — ADR-002)

- [x] 3.1 `CT-05.1` a `CT-05.3` continuam a passar (Pest e Playwright).
- [x] 3.2 `CT-05.4` em Pest e Playwright (`e2e/uc05.spec.ts`).
- [x] 3.3 `CT-05.5` em Pest e Playwright (`e2e/uc05.spec.ts`).
- [x] 3.4 `CT-05.6` em Pest e Playwright à API (`e2e/api/uc05.api.spec.ts`).
- [x] 3.5 `CT-05.7` em Pest e Playwright à API (`e2e/api/uc05.api.spec.ts`).
- [x] 3.6 Correr `php artisan test` e `npx playwright test` com todos os testes a passar antes do arquivo.
