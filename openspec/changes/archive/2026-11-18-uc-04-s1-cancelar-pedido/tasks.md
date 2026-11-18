# Tasks: UC-04.S1 - Cancelar Pedido de Transporte (fluxo básico)

## 1. Backend

- [x] 1.1 Implementar `PedidoService::cancelar` com cancelamento da missão (`MissaoService::cancelarPorPedido`) e notificação do voluntário.

## 2. Frontend

- [x] 2.1 Formulário de cancelamento com motivo no detalhe do pedido (`data-testid="cancelar-pedido"`).

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-04.1 Cancelamento liberta o voluntário` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Correr `php artisan test` com todos os testes a passar antes do arquivo.
