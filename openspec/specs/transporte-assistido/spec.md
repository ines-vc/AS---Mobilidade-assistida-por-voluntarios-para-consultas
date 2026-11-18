# transporte-assistido Specification

## Purpose
Pedidos de transporte assistido para consultas não urgentes: submissão pelo portal ou por canal assistido com regras de antecedência e elegibilidade (UC-01), consulta e filtro do histórico (UC-03), cancelamento e cancelamento tardio (UC-04) e atribuição automática a voluntários pelo motor de matching (UC-05).

## Requirements

### Requirement: UC-01 Solicitar transporte assistido
O sistema SHALL permitir que um técnico social autenticado submeta, em nome de um utente elegível, um pedido de transporte assistido com data, hora, unidade de saúde, nº da consulta, ponto de recolha e condicionantes, apresentando um resumo antes da confirmação e registando o pedido no estado "Pendente de Triagem" quando a consulta for daqui a pelo menos 24 horas, com confirmação em menos de 2 segundos (BR-01, BR-03, RNF-02).

#### Scenario: CT-01.1 Agendamento válido fica Pendente de Triagem
- **WHEN** um técnico social autenticado, com a utente Benedita Sousa com perfil registado e consulta no Hospital de Aveiro daqui a 5 dias com o nº de consulta 48213, preenche data, hora, unidade, nº da consulta e ponto de recolha e confirma o resumo
- **THEN** o pedido fica registado no estado "Pendente de Triagem" e o técnico recebe a confirmação

#### Scenario: CT-01.2 Confirmação em menos de 2 segundos
- **WHEN** o formulário de pedido está preenchido com dados válidos e o técnico confirma a submissão
- **THEN** a confirmação aparece em menos de 2 segundos

### Requirement: UC-01 Submissão por canal assistido
O sistema SHALL permitir que o operador da IPSS registe no portal um pedido de transporte em nome de um utente elegível que o solicitou por telefone, registando o pedido em "Pendente de Triagem" associado ao utente, com o canal "assistido" e o operador identificados (BR-03).

#### Scenario: CT-01.3 Operador regista pedido em nome da utente
- **WHEN** a Benedita não usa a app e liga para a IPSS, e o operador autenticado no portal regista o pedido em nome dela
- **THEN** o pedido fica "Pendente de Triagem", associado à utente, com o canal "assistido" e o operador identificados

### Requirement: UC-01 Antecedência mínima de agendamento
O sistema SHALL registar no estado "Sob Validação da IPSS", com alerta de validação urgente, os pedidos submetidos com menos de 24 horas de antecedência em relação à consulta, e no estado "Pendente de Triagem", sem validação manual, os pedidos com pelo menos 24 horas (BR-01).

#### Scenario: CT-01.4 Consulta daqui a 10 horas fica Sob Validação da IPSS
- **WHEN** a consulta é daqui a 10 horas e o técnico submete o pedido
- **THEN** o pedido fica "Sob Validação da IPSS" e é emitido um alerta de validação urgente

#### Scenario: CT-01.5 Consulta daqui a 25 horas fica Pendente de Triagem
- **WHEN** a consulta é daqui a 25 horas e o técnico submete o pedido
- **THEN** o pedido fica "Pendente de Triagem", sem validação manual

### Requirement: UC-03 Consultar histórico e estado de pedidos
O sistema SHALL listar todos os pedidos de transporte de um utente com o respetivo estado e SHALL mostrar, no detalhe de um pedido, o voluntário atribuído, o horário e o estado (RNF-02).

#### Scenario: CT-03.1 Histórico lista os 5 pedidos e mostra o detalhe
- **WHEN** a utente tem 1 pedido "Pendente", 1 "Atribuído" e 3 "Concluídos" e o ator abre "Histórico e Pedidos" e escolhe o pedido "Atribuído"
- **THEN** são listados os 5 pedidos com o seu estado e o detalhe mostra o voluntário, o horário e o estado

### Requirement: UC-03 Filtrar pedidos e informar ausência de pedidos
O sistema SHALL permitir filtrar o histórico de pedidos de um utente por estado e SHALL apresentar a mensagem "Não existem pedidos registados" quando o utente não tem pedidos.

#### Scenario: CT-03.2 Filtrar por Concluído lista 3 pedidos
- **WHEN** a utente tem os mesmos 5 pedidos e o ator filtra pelo estado "Concluído"
- **THEN** são listados apenas os 3 pedidos concluídos

#### Scenario: CT-03.3 Utente sem pedidos vê a mensagem
- **WHEN** o utente acabou de se registar, não tem pedidos e o ator abre "Histórico e Pedidos"
- **THEN** o sistema mostra a mensagem "Não existem pedidos registados"

### Requirement: UC-04 Cancelar pedido de transporte
O sistema SHALL permitir cancelar um pedido de transporte indicando o motivo, passando o pedido a "Cancelado", notificando o voluntário atribuído e libertando-o nesse horário.

#### Scenario: CT-04.1 Cancelamento liberta o voluntário
- **WHEN** um pedido "Atribuído" a um voluntário, com viagem daqui a 2 dias, é cancelado pelo ator com o motivo "consulta desmarcada"
- **THEN** o pedido fica "Cancelado", o voluntário é notificado e volta a estar disponível nesse horário

### Requirement: UC-04 Cancelamento tardio
O sistema SHALL marcar como "cancelamento tardio" o cancelamento de um pedido feito a menos de 2 horas da viagem e SHALL notificar de imediato o voluntário atribuído e o Gestor da IPSS.

#### Scenario: CT-04.2 Cancelamento a 1 hora da viagem é tardio
- **WHEN** um pedido "Atribuído", com viagem daqui a 1 hora, e o ator tenta cancelar
- **THEN** o pedido fica "Cancelado" e marcado como "cancelamento tardio", e o voluntário e o Gestor da IPSS são notificados de imediato

### Requirement: UC-05 Calcular e atribuir voluntário
O sistema SHALL atribuir cada pedido "Pendente de Triagem" ao voluntário autorizado, disponível e compatível com o grau de mobilidade do utente que estiver mais próximo do ponto de recolha, notificando-o e passando o pedido a "Atribuído", em menos de 5 segundos por atribuição, e SHALL não atribuir a voluntários com veículo próprio os pedidos de utentes com mobilidade severa (BR-02, RNF-01).

#### Scenario: CT-05.1 Atribuição ao voluntário mais próximo
- **WHEN** existe um pedido "Pendente de Triagem" de um utente com mobilidade ligeira e dois voluntários autorizados com veículo próprio, disponíveis no horário, a 3 km e a 12 km da recolha, e o motor de matching é acionado
- **THEN** o pedido é atribuído ao voluntário a 3 km, que é notificado, e o estado passa a "Atribuído"

#### Scenario: CT-05.2 Cada atribuição em menos de 5 segundos
- **WHEN** existem 100 pedidos "Pendente de Triagem" e o motor de matching é acionado
- **THEN** cada atribuição é calculada em menos de 5 segundos

#### Scenario: CT-05.3 Mobilidade severa não vai em veículo próprio
- **WHEN** existe um pedido de um utente com mobilidade severa, só há voluntários com veículo próprio disponíveis e o motor de matching é acionado
- **THEN** o pedido não é atribuído a um voluntário com veículo próprio
