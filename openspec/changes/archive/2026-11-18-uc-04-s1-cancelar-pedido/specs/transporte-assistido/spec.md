## ADDED Requirements

### Requirement: UC-04 Cancelar pedido de transporte
O sistema SHALL permitir cancelar um pedido de transporte indicando o motivo, passando o pedido a "Cancelado", notificando o voluntário atribuído e libertando-o nesse horário.

#### Scenario: CT-04.1 Cancelamento liberta o voluntário
- **WHEN** um pedido "Atribuído" a um voluntário, com viagem daqui a 2 dias, é cancelado pelo ator com o motivo "consulta desmarcada"
- **THEN** o pedido fica "Cancelado", o voluntário é notificado e volta a estar disponível nesse horário
