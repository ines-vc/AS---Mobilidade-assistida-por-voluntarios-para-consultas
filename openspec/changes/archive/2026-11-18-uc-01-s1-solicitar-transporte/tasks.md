# Tasks: UC-01.S1 - Solicitar Transporte Assistido (fluxo básico)

## 1. Backend

- [x] 1.1 Criar migrations e modelos `Ipss`, `Utente` e `PedidoTransporte` (estado, canal, nº consulta, data/hora em UTC, campos sensíveis cifrados).
- [x] 1.2 Implementar `PedidoService::validar` (BR-03 elegibilidade, BR-01 antecedência) e `PedidoService::submeter` com estado inicial "Pendente de Triagem" e notificação de confirmação.
- [x] 1.3 Implementar login com utilizadores de teste por perfil e seeders com os dados do CT-01.1 (Benedita Sousa, Hospital de Aveiro, consulta 48213).

## 2. Frontend

- [x] 2.1 Formulário de pedido acessível (labels, letra grande, `data-testid`) e ecrã de resumo com botão Confirmar.
- [x] 2.2 Ecrã de pedido registado com a mensagem de confirmação e o estado.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-01.1 Agendamento válido fica Pendente de Triagem` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Teste automático `CT-01.2 Confirmação em menos de 2 segundos` (Pest), com os valores do caso de teste da SRS.
- [x] 3.3 Correr `php artisan test` com todos os testes a passar antes do arquivo.
