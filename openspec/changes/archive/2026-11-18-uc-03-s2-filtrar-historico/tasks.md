# Tasks: UC-03.S2 - Filtrar Pedidos e Histórico Vazio (A1 + E1)

## 1. Backend

- [x] 1.1 Aplicar o filtro por estado em `PedidoService::historico` com validação dos valores aceites.

## 2. Frontend

- [x] 2.1 Seletor de estado no histórico e mensagens de lista vazia (`data-testid="pedidos-vazio"`).

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-03.2 Filtrar por Concluído lista 3 pedidos` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Teste automático `CT-03.3 Utente sem pedidos vê a mensagem` (Pest), com os valores do caso de teste da SRS.
- [x] 3.3 Correr `php artisan test` com todos os testes a passar antes do arquivo.
