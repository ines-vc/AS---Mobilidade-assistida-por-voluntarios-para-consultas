# Tasks: UC-01.S2 - Solicitar Transporte por Canal Assistido (A1)

## 1. Backend

- [x] 1.1 Acrescentar `canal` e `criado_por` ao pedido e derivar o canal do perfil do autor em `PedidoService::submeter`.
- [x] 1.2 Criar o perfil `operador_ipss` e o utilizador de teste correspondente.

## 2. Frontend

- [x] 2.1 Mostrar no resumo e no detalhe do pedido o canal e o operador que o registou.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-01.3 Operador regista pedido em nome da utente` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Correr `php artisan test` com todos os testes a passar antes do arquivo.
