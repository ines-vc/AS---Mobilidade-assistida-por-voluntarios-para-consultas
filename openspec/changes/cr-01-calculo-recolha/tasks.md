# Tasks: CR-01 - Cálculo automático da recolha e consultas recorrentes

## 1. Backend

- [ ] 1.1 Migration `recolha_origem` e `motivo_validacao`; parâmetros do cálculo em `config/mobiassiste.php`.
- [ ] 1.2 `PedidoService::recolha` (BR-07: cálculo, antecipação, sem localização) aplicado a cada ocorrência.
- [ ] 1.3 `PedidoService::cancelarSerie` e âmbito do cancelamento nos controllers do Portal e da área do utente.

## 2. Frontend

- [ ] 2.1 Campo "Antecipar a recolha (opcional)" (ou obrigatório sem localização); resumo e detalhe com a hora e a origem; escolha "só esta / esta e as seguintes".

## 3. Testes (um por scenario; Pest e Playwright — ADR-002)

- [ ] 3.1 `CT-01.1` atualizado (recolha calculada 10:10).
- [ ] 3.2 `CT-01.2` sem alteração.
- [ ] 3.3 `CT-01.6` atualizado (antecipada).
- [ ] 3.4 `CT-01.7` atualizado (mensagem com a hora calculada).
- [ ] 3.5 `CT-01.8` atualizado (recolha calculada em cada ocorrência); `CT-01.9`, `CT-01.10` sem alteração.
- [ ] 3.6 `CT-01.11` novo (Pest e `e2e/cr01.spec.ts`).
- [ ] 3.7 `CT-01.12` novo (Pest e `e2e/cr01.spec.ts`).
- [ ] 3.8 `CT-04.1` sem alteração; `CT-04.3` novo (Pest e `e2e/cr01.spec.ts`).
- [ ] 3.9 Teste de mutação: com outra margem, `CT-01.11` e `CT-01.8` falham.
- [ ] 3.10 Correr `php artisan test` e `npx playwright test` com todos os testes a passar antes do arquivo.
