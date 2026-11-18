## ADDED Requirements

### Requirement: UC-01 Antecedência mínima de agendamento
O sistema SHALL registar no estado "Sob Validação da IPSS", com alerta de validação urgente, os pedidos submetidos com menos de 24 horas de antecedência em relação à consulta, e no estado "Pendente de Triagem", sem validação manual, os pedidos com pelo menos 24 horas (BR-01).

#### Scenario: CT-01.4 Consulta daqui a 10 horas fica Sob Validação da IPSS
- **WHEN** a consulta é daqui a 10 horas e o técnico submete o pedido
- **THEN** o pedido fica "Sob Validação da IPSS" e é emitido um alerta de validação urgente

#### Scenario: CT-01.5 Consulta daqui a 25 horas fica Pendente de Triagem
- **WHEN** a consulta é daqui a 25 horas e o técnico submete o pedido
- **THEN** o pedido fica "Pendente de Triagem", sem validação manual
