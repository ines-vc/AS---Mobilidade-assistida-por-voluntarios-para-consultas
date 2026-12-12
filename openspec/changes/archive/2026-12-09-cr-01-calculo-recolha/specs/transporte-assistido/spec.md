## MODIFIED Requirements

### Requirement: UC-01 Solicitar transporte assistido
O sistema SHALL permitir que um técnico social autenticado submeta, em nome de um utente elegível, um pedido de transporte assistido com data, hora, unidade de saúde, nº da consulta, ponto de recolha e condicionantes, apresentando um resumo antes da confirmação e registando o pedido no estado "Pendente de Triagem" quando a consulta for daqui a pelo menos 24 horas, com confirmação em menos de 2 segundos. A hora de recolha SHALL ser calculada automaticamente — hora da consulta menos 15 minutos menos o tempo de viagem entre a morada do utente e a unidade de saúde, a 30 km/h, arredondado por excesso a 5 minutos — e só pode ser antecipada pelo requerente; sem localização da morada, é indicada à mão e o pedido fica "Sob Validação da IPSS". O requerente SHALL poder indicar que a consulta é recorrente (semanal, quinzenal ou mensal, com data-limite igual ou posterior à primeira consulta), sendo registado um pedido por ocorrência, cada um com a sua hora de recolha calculada e o seu estado (BR-01, BR-03, BR-07 [CR-01], BR-08 [CR-01], RNF-02).

#### Scenario: CT-01.1 Agendamento válido fica Pendente de Triagem
- **WHEN** um técnico social autenticado, com a utente Benedita Sousa com perfil registado e consulta no Hospital de Aveiro daqui a 5 dias às 10:30 com o nº de consulta 48213, preenche data, hora, unidade, nº da consulta e ponto de recolha e confirma o resumo
- **THEN** o pedido fica registado no estado "Pendente de Triagem", com a recolha calculada às 10:10, e o técnico recebe a confirmação

#### Scenario: CT-01.2 Confirmação em menos de 2 segundos
- **WHEN** o formulário de pedido está preenchido com dados válidos e o técnico confirma a submissão
- **THEN** a confirmação aparece em menos de 2 segundos

#### Scenario: CT-01.6 Recolha às 09:45 fica registada
- **WHEN** a Benedita tem consulta no Hospital de Aveiro daqui a 5 dias às 10:30 (recolha calculada às 10:10) e o técnico antecipa a recolha para as 09:45 e confirma
- **THEN** o pedido fica registado com a hora de recolha 09:45, indicada como antecipada, visível no resumo e no detalhe do pedido

#### Scenario: CT-01.7 Recolha depois da consulta é recusada
- **WHEN** a consulta é às 10:30, a recolha calculada é às 10:10 e o técnico indica a recolha às 11:00
- **THEN** o sistema não regista e indica que a hora de recolha não pode ser depois das 10:10

#### Scenario: CT-01.8 Recorrência semanal cria 4 pedidos
- **WHEN** a primeira consulta é na segunda-feira 04/01/2027 às 10:30 e o técnico marca "recorrente, semanal, até 25/01/2027" e confirma
- **THEN** são registados 4 pedidos (04, 11, 18 e 25/01) "Pendente de Triagem", com a mesma hora, a mesma unidade e a recolha calculada às 10:10 em cada um

#### Scenario: CT-01.9 Recorrência mensal cria 6 pedidos
- **WHEN** a primeira consulta é a 15/01/2027 e o técnico marca "recorrente, mensal, até 15/06/2027" e confirma
- **THEN** são registados 6 pedidos, no dia 15 de cada mês de janeiro a junho

#### Scenario: CT-01.10 Data-limite anterior à primeira consulta é recusada
- **WHEN** a primeira consulta é a 04/01/2027 e o técnico marca "recorrente, quinzenal, até 28/12/2026"
- **THEN** o sistema não regista e indica que a data-limite tem de ser posterior à primeira consulta

#### Scenario: CT-01.11 Hora de recolha calculada automaticamente
- **WHEN** a Benedita mora a 0,7 km do Hospital de Aveiro, tem consulta às 10:30 e o técnico submete o pedido sem indicar a hora de recolha
- **THEN** a recolha fica às 10:10 (5 min de viagem e 15 min de margem), indicada como calculada no resumo e no detalhe

#### Scenario: CT-01.12 Morada sem localização fica sob validação da IPSS
- **WHEN** a morada do utente Albano Rocha não tem localização e o técnico indica a recolha às 09:45 para uma consulta às 10:30 daqui a 5 dias
- **THEN** o pedido fica "Sob Validação da IPSS", com o motivo "Recolha sem cálculo automático (morada sem localização)" e a recolha às 09:45

### Requirement: UC-04 Cancelar pedido de transporte
O sistema SHALL permitir cancelar um pedido de transporte indicando o motivo, passando o pedido a "Cancelado", notificando o voluntário atribuído e libertando-o nesse horário; num pedido de uma série recorrente, SHALL permitir cancelar só essa ocorrência ou essa e as seguintes ainda canceláveis, mantendo as anteriores (BR-08 [CR-01]).

#### Scenario: CT-04.1 Cancelamento liberta o voluntário
- **WHEN** um pedido "Atribuído" a um voluntário, com viagem daqui a 2 dias, é cancelado pelo ator com o motivo "consulta desmarcada"
- **THEN** o pedido fica "Cancelado", o voluntário é notificado e volta a estar disponível nesse horário

#### Scenario: CT-04.3 Cancelar esta e as seguintes de uma série
- **WHEN** a série semanal tem consultas a 04, 11, 18 e 25/01/2027 e o técnico cancela a de 11/01 escolhendo "esta e as seguintes"
- **THEN** as consultas de 11, 18 e 25/01 ficam "Canceladas" e a de 04/01 mantém-se "Pendente de Triagem"

## REMOVED Requirements

### Requirement: UC-01 Pedido para consultas recorrentes
**Reason**: Faz parte do CR-01 e passa a integrar o requirement "UC-01 Solicitar transporte assistido" (os scenarios CT-01.8 a CT-01.10 foram para esse bloco), corrigindo o `ADDED` usado em 2026-12-02.
**Migration**: Nenhuma no código; os testes CT-01.8 a CT-01.10 mantêm-se, o CT-01.8 passa a verificar a recolha calculada.
