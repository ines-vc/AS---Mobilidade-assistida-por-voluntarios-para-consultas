# Tasks: UC-08.S1 - Realizar Missão de Transporte (fluxo básico)

## 1. Backend

- [x] 1.1 Implementar a máquina de estados em `MissaoService` (aceitar, checkin, concluir) com carimbos temporais e conclusão do pedido.
- [x] 1.2 Criar `movimentos_banco_tempo` e `BancoTempoService::creditarMissao` (BR-04, idempotente).
- [x] 1.3 Expor os endpoints de missões e notificações em `/api/v1` com autenticação Sanctum.

## 2. Frontend

- [x] 2.1 App do Voluntário: lista de missões com o botão da próxima etapa e notificações recentes.
- [x] 2.2 Polling de notificações a cada 1 s (ADR-006).

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-08.1 Missão concluída credita 2h15` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Teste automático `CT-08.2 Aceitação em no máximo 3 toques` (Pest), com os valores do caso de teste da SRS.
- [x] 3.3 Correr `php artisan test` com todos os testes a passar antes do arquivo.
