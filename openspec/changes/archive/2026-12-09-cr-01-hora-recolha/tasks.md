# Tasks: CR-01 - Hora de recolha (UC-01.S4)

## 1. Backend

- [x] 1.1 Confirmar que `PedidoService::validar` aplica a BR-07 e que `PedidoService::cancelar` usa `horaViagem()` (hora de recolha).

## 2. Frontend

- [x] 2.1 Confirmar a hora de recolha no resumo, no detalhe, no histórico e na App do Voluntário.

## 3. Testes (um por scenario; Pest e Playwright — ADR-002)

- [x] 3.1 `CT-01.1` atualizado: recolha 09:45 verificada no detalhe (Pest e Playwright `e2e/uc01.spec.ts`).
- [x] 3.2 `CT-01.2` sem alteração.
- [x] 3.3 `CT-01.6` em Playwright (`e2e/cr01.spec.ts`).
- [x] 3.4 `CT-01.7` em Playwright (`e2e/cr01.spec.ts`).
- [x] 3.5 `CT-04.2` atualizado (mesmo nome do scenario): viagem = recolha daqui a 1 hora e consulta daqui a 2 horas (Pest e Playwright `e2e/cr01.spec.ts`).
- [x] 3.6 Correr `php artisan test` e `npx playwright test` com todos os testes a passar antes do arquivo.
