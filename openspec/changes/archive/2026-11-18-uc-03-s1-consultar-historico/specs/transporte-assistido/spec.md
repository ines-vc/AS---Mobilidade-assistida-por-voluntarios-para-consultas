## ADDED Requirements

### Requirement: UC-03 Consultar histórico e estado de pedidos
O sistema SHALL listar todos os pedidos de transporte de um utente com o respetivo estado e SHALL mostrar, no detalhe de um pedido, o voluntário atribuído, o horário e o estado (RNF-02).

#### Scenario: CT-03.1 Histórico lista os 5 pedidos e mostra o detalhe
- **WHEN** a utente tem 1 pedido "Pendente", 1 "Atribuído" e 3 "Concluídos" e o ator abre "Histórico e Pedidos" e escolhe o pedido "Atribuído"
- **THEN** são listados os 5 pedidos com o seu estado e o detalhe mostra o voluntário, o horário e o estado
