# Tasks: UC-05.S3 + UC-07.S1 - Reencaminhamento para Operador de Recurso

## 1. Backend

- [ ] 1.1 `TransporteRecursoGateway` e `SimuladorTransporteRecurso` registados no service container (ADR-005).
- [ ] 1.2 Migration e modelo `ServicoRecurso`; `OperadorRecursoService::aplicavel` (BR-06) e `reencaminhar` (UC-07 passos 2 a 4, notificações).
- [ ] 1.3 `MatchingService::semRecurso` (UC-05 E1) e alerta ao gestor para mobilidade severa; cancelamento do serviço no UC-04.

## 2. Frontend

- [ ] 2.1 Resultado do matching "reencaminhado para …"; detalhe do pedido com operador, motorista, referência e tarifa.

## 3. Testes (um por scenario — ADR-002)

- [ ] 3.1 `CT-05.8` em Pest e Playwright (`e2e/uc07.spec.ts`).
- [ ] 3.2 `CT-05.9` em Pest e Playwright (`e2e/uc07.spec.ts`).
- [ ] 3.3 `CT-07.1` em Pest e Playwright (`e2e/uc07.spec.ts`).
- [ ] 3.4 Correr `php artisan test` e `npx playwright test` com todos os testes a passar antes do arquivo.
