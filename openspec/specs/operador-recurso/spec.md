# operador-recurso Specification

## Purpose
Reencaminhamento de pedidos sem recurso da rede principal para operadores Táxi/TVDE parceiros, com motorista, referência e tarifa convencionada (UC-07, BR-06).

## Requirements

### Requirement: UC-07 Reencaminhar pedido para operador de recurso
O sistema SHALL enviar ao operador Táxi/TVDE parceiro a solicitação de um pedido reencaminhado e, quando o operador aceitar à tarifa convencionada, SHALL passar o pedido a "Atribuído" ao operador, associando o motorista, a matrícula e a referência do serviço, e notificar o autor do pedido e o utente, se tiver conta (BR-06).

#### Scenario: CT-07.1 Operador aceita: pedido atribuído com motorista, referência e tarifa
- **WHEN** um pedido urgente sem voluntário nem viatura é reencaminhado e o operador "Táxis Aveiro" aceita o serviço
- **THEN** o pedido fica "Atribuído" ao operador, com o motorista, a referência e a tarifa do serviço, e o autor do pedido é notificado
