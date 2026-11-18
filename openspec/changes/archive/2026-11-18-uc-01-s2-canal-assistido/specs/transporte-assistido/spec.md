## ADDED Requirements

### Requirement: UC-01 Submissão por canal assistido
O sistema SHALL permitir que o operador da IPSS registe no portal um pedido de transporte em nome de um utente elegível que o solicitou por telefone, registando o pedido em "Pendente de Triagem" associado ao utente, com o canal "assistido" e o operador identificados (BR-03).

#### Scenario: CT-01.3 Operador regista pedido em nome da utente
- **WHEN** a Benedita não usa a app e liga para a IPSS, e o operador autenticado no portal regista o pedido em nome dela
- **THEN** o pedido fica "Pendente de Triagem", associado à utente, com o canal "assistido" e o operador identificados
