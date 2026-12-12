## MODIFIED Requirements

### Requirement: UC-01 Solicitar transporte assistido
O sistema SHALL permitir que um técnico social autenticado submeta, em nome de um utente elegível, um pedido de transporte assistido com data, hora, hora de recolha, unidade de saúde, nº da consulta, ponto de recolha e condicionantes, apresentando um resumo antes da confirmação e registando o pedido no estado "Pendente de Triagem" quando a consulta for daqui a pelo menos 24 horas, com confirmação em menos de 2 segundos; a hora de recolha é obrigatória e anterior à hora da consulta no mesmo dia, e é mostrada no resumo e no detalhe do pedido (BR-01, BR-03, BR-07 [CR-01], RNF-02).

#### Scenario: CT-01.1 Agendamento válido fica Pendente de Triagem
- **WHEN** um técnico social autenticado, com a utente Benedita Sousa com perfil registado e consulta no Hospital de Aveiro daqui a 5 dias às 10:30 com o nº de consulta 48213, preenche data, hora, recolha às 09:45, unidade, nº da consulta e ponto de recolha e confirma o resumo
- **THEN** o pedido fica registado no estado "Pendente de Triagem" e o técnico recebe a confirmação

#### Scenario: CT-01.2 Confirmação em menos de 2 segundos
- **WHEN** o formulário de pedido está preenchido com dados válidos e o técnico confirma a submissão
- **THEN** a confirmação aparece em menos de 2 segundos

#### Scenario: CT-01.6 Recolha às 09:45 fica registada
- **WHEN** a Benedita tem consulta no Hospital de Aveiro daqui a 5 dias às 10:30 e o técnico indica a recolha às 09:45 e confirma
- **THEN** o pedido fica registado com a hora de recolha 09:45, visível no resumo e no detalhe do pedido

#### Scenario: CT-01.7 Recolha depois da consulta é recusada
- **WHEN** a consulta é às 10:30 e o técnico indica a recolha às 11:00
- **THEN** o sistema não regista e indica que a hora de recolha tem de ser anterior à consulta

### Requirement: UC-04 Cancelamento tardio
O sistema SHALL marcar como "cancelamento tardio" o cancelamento de um pedido feito a menos de 2 horas da viagem, sendo a hora da viagem a hora de recolha, e SHALL notificar de imediato o voluntário atribuído e o Gestor da IPSS (BR-07 [CR-01]).

#### Scenario: CT-04.2 Cancelamento a 1 hora da viagem é tardio
- **WHEN** um pedido "Atribuído", com viagem (recolha) daqui a 1 hora e consulta daqui a 2 horas, e o ator tenta cancelar
- **THEN** o pedido fica "Cancelado" e marcado como "cancelamento tardio", e o voluntário e o Gestor da IPSS são notificados de imediato

## REMOVED Requirements

### Requirement: UC-01 Hora de recolha
**Reason**: Integrado no requirement "UC-01 Solicitar transporte assistido" pelo CR-01 (os scenarios CT-01.6 e CT-01.7 passaram para esse bloco).
**Migration**: Nenhuma no código; os testes CT-01.6 e CT-01.7 mantêm-se.
