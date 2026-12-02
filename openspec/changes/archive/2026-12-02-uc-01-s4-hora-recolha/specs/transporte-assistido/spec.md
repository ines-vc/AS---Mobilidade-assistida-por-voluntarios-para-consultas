## ADDED Requirements

### Requirement: UC-01 Hora de recolha
O sistema SHALL exigir em cada pedido de transporte a hora de recolha do utente, anterior à hora da consulta no mesmo dia, e SHALL mostrá-la no resumo e no detalhe do pedido (BR-07).

#### Scenario: CT-01.6 Recolha às 09:45 fica registada
- **WHEN** a Benedita tem consulta no Hospital de Aveiro daqui a 5 dias às 10:30 e o técnico indica a recolha às 09:45 e confirma
- **THEN** o pedido fica registado com a hora de recolha 09:45, visível no resumo e no detalhe do pedido

#### Scenario: CT-01.7 Recolha depois da consulta é recusada
- **WHEN** a consulta é às 10:30 e o técnico indica a recolha às 11:00
- **THEN** o sistema não regista e indica que a hora de recolha tem de ser anterior à consulta
