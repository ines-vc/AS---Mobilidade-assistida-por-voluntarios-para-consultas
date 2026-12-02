# Tasks: UC-01.S5 - Pedido para Consultas Recorrentes (A2) (CR-02)

## 1. Backend

- [x] 1.1 Migration: `serie_id`, `periodicidade`, `serie_fim` nos pedidos.
- [x] 1.2 `PedidoService::ocorrencias` (BR-08) e registo de um pedido por ocorrência em `submeter`, numa transação.

## 2. Frontend

- [x] 2.1 Pergunta de recorrência no formulário, lista de datas no resumo e indicação da série no detalhe e no histórico.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-01.8 Recorrência semanal cria 4 pedidos` (Pest), com os valores do caso de teste.
- [x] 3.2 Teste automático `CT-01.9 Recorrência mensal cria 6 pedidos` (Pest), com os valores do caso de teste.
- [x] 3.3 Teste automático `CT-01.10 Data-limite anterior à primeira consulta é recusada` (Pest), com os valores do caso de teste.
- [x] 3.4 Correr `php artisan test` com todos os testes a passar antes do arquivo.
