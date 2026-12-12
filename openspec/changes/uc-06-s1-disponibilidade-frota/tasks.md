# Tasks: UC-06.S1 - Definir a Disponibilidade da Frota de Parceiros

## 1. Backend

- [ ] 1.1 Migrations e modelos `ViaturaAdaptada` e `PeriodoViatura`; seeder da carrinha AA-11-22.
- [ ] 1.2 `FrotaService::definirDisponibilidade` e `FrotaService::estaDisponivel`.

## 2. Frontend

- [ ] 2.1 Ecrã `/portal/frota` com catálogo, calendário e formulário de disponibilidade (só Gestor da IPSS).

## 3. Testes (um por scenario — ADR-002)

- [ ] 3.1 `CT-06.1` em Pest (`tests/Feature/UC06`) e Playwright (`e2e/uc06.spec.ts`).
- [ ] 3.2 Correr `php artisan test` e `npx playwright test` com todos os testes a passar antes do arquivo.
