## ADDED Requirements

### Requirement: UC-01 Solicitar transporte assistido
O sistema SHALL permitir que um técnico social autenticado submeta, em nome de um utente elegível, um pedido de transporte assistido com data, hora, unidade de saúde, nº da consulta, ponto de recolha e condicionantes, apresentando um resumo antes da confirmação e registando o pedido no estado "Pendente de Triagem" quando a consulta for daqui a pelo menos 24 horas, com confirmação em menos de 2 segundos (BR-01, BR-03, RNF-02).

#### Scenario: CT-01.1 Agendamento válido fica Pendente de Triagem
- **WHEN** um técnico social autenticado, com a utente Benedita Sousa com perfil registado e consulta no Hospital de Aveiro daqui a 5 dias com o nº de consulta 48213, preenche data, hora, unidade, nº da consulta e ponto de recolha e confirma o resumo
- **THEN** o pedido fica registado no estado "Pendente de Triagem" e o técnico recebe a confirmação

#### Scenario: CT-01.2 Confirmação em menos de 2 segundos
- **WHEN** o formulário de pedido está preenchido com dados válidos e o técnico confirma a submissão
- **THEN** a confirmação aparece em menos de 2 segundos
