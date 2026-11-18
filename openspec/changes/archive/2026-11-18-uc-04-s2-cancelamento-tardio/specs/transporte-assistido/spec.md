## ADDED Requirements

### Requirement: UC-04 Cancelamento tardio
O sistema SHALL marcar como "cancelamento tardio" o cancelamento de um pedido feito a menos de 2 horas da viagem e SHALL notificar de imediato o voluntário atribuído e o Gestor da IPSS.

#### Scenario: CT-04.2 Cancelamento a 1 hora da viagem é tardio
- **WHEN** um pedido "Atribuído", com viagem daqui a 1 hora, e o ator tenta cancelar
- **THEN** o pedido fica "Cancelado" e marcado como "cancelamento tardio", e o voluntário e o Gestor da IPSS são notificados de imediato
