## ADDED Requirements

### Requirement: UC-05 Reencaminhamento por indisponibilidade da rede
O sistema SHALL, quando o motor de matching não encontra recurso elegível para um pedido, acionar o reencaminhamento para um operador de recurso (UC-07) se faltarem menos de 2 horas para a recolha e o utente não exigir viatura adaptada, e SHALL manter o pedido "Pendente de Triagem" quando faltarem 2 horas ou mais (BR-02, BR-06).

#### Scenario: CT-05.8 Sem rede e recolha daqui a 1h30, o pedido segue para o operador
- **WHEN** a utente tem mobilidade ligeira, nenhum voluntário está disponível, a recolha é daqui a 1h30 e o motor de matching é acionado
- **THEN** o pedido é reencaminhado para o operador de recurso (UC-07)

#### Scenario: CT-05.9 Sem rede e recolha daqui a 2 dias, o pedido fica pendente
- **WHEN** a utente tem mobilidade ligeira, nenhum voluntário está disponível, a recolha é daqui a 2 dias e o motor de matching é acionado
- **THEN** o pedido continua "Pendente de Triagem"
