## ADDED Requirements

### Requirement: UC-03 Filtrar pedidos e informar ausência de pedidos
O sistema SHALL permitir filtrar o histórico de pedidos de um utente por estado e SHALL apresentar a mensagem "Não existem pedidos registados" quando o utente não tem pedidos.

#### Scenario: CT-03.2 Filtrar por Concluído lista 3 pedidos
- **WHEN** a utente tem os mesmos 5 pedidos e o ator filtra pelo estado "Concluído"
- **THEN** são listados apenas os 3 pedidos concluídos

#### Scenario: CT-03.3 Utente sem pedidos vê a mensagem
- **WHEN** o utente acabou de se registar, não tem pedidos e o ator abre "Histórico e Pedidos"
- **THEN** o sistema mostra a mensagem "Não existem pedidos registados"
