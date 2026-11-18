# Tasks: UC-01.S3 - Antecedência Inferior a 24 h (E1)

## 1. Backend

- [x] 1.1 Calcular o estado inicial em `PedidoService` conforme a antecedência (BR-01) e notificar os gestores da IPSS no caso E1.

## 2. Frontend

- [x] 2.1 Mostrar o aviso de validação urgente no resumo e no ecrã de confirmação (`data-testid="alerta-validacao-urgente"`).

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-01.4 Consulta daqui a 10 horas fica Sob Validação da IPSS` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Teste automático `CT-01.5 Consulta daqui a 25 horas fica Pendente de Triagem` (Pest), com os valores do caso de teste da SRS.
- [x] 3.3 Correr `php artisan test` com todos os testes a passar antes do arquivo.
