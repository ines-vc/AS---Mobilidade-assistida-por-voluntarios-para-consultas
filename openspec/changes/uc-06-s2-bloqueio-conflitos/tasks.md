# Tasks: UC-06.S2 - Manutenção e Conflitos de Horário

## 1. Backend

- [ ] 1.1 `FrotaService::bloquearManutencao` (dia inteiro ou intervalo) e `FrotaService::estado`.
- [ ] 1.2 Deteção de conflito em `FrotaService::definirDisponibilidade` (E1); `estaDisponivel` exclui bloqueios.

## 2. Frontend

- [ ] 2.1 Formulário de bloqueio, indicação "Em manutenção" no calendário e verificação por dia e hora.

## 3. Testes (um por scenario — ADR-002)

- [ ] 3.1 `CT-06.2` em Pest e Playwright (`e2e/uc06.spec.ts`).
- [ ] 3.2 `CT-06.3` em Pest e Playwright (`e2e/uc06.spec.ts`).
- [ ] 3.3 Correr `php artisan test` e `npx playwright test` com todos os testes a passar antes do arquivo.
