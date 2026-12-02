## ADDED Requirements

### Requirement: UC-01 Pedido para consultas recorrentes
O sistema SHALL permitir indicar que a consulta é recorrente, com periodicidade semanal, quinzenal ou mensal e uma data-limite igual ou posterior à primeira consulta, registando um pedido por ocorrência com a mesma hora, hora de recolha, unidade de saúde e nº de consulta (BR-01, BR-08).

#### Scenario: CT-01.8 Recorrência semanal cria 4 pedidos
- **WHEN** a primeira consulta é na segunda-feira 04/01/2027 às 10:30 e o técnico marca "recorrente, semanal, até 25/01/2027" e confirma
- **THEN** são registados 4 pedidos (04, 11, 18 e 25/01) "Pendente de Triagem", com a mesma hora e unidade

#### Scenario: CT-01.9 Recorrência mensal cria 6 pedidos
- **WHEN** a primeira consulta é a 15/01/2027 e o técnico marca "recorrente, mensal, até 15/06/2027" e confirma
- **THEN** são registados 6 pedidos, no dia 15 de cada mês de janeiro a junho

#### Scenario: CT-01.10 Data-limite anterior à primeira consulta é recusada
- **WHEN** a primeira consulta é a 04/01/2027 e o técnico marca "recorrente, quinzenal, até 28/12/2026"
- **THEN** o sistema não regista e indica que a data-limite tem de ser posterior à primeira consulta
