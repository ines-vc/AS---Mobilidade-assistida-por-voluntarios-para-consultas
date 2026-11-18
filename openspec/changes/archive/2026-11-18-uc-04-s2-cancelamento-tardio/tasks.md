# Tasks: UC-04.S2 - Cancelamento Tardio (E1)

## 1. Backend

- [x] 1.1 Marcar `cancelamento_tardio` em `PedidoService::cancelar` e notificar os gestores da IPSS.

## 2. Frontend

- [x] 2.1 Indicação "cancelamento tardio" no detalhe e no histórico do pedido.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-04.2 Cancelamento a 1 hora da viagem é tardio` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Correr `php artisan test` com todos os testes a passar antes do arquivo.
