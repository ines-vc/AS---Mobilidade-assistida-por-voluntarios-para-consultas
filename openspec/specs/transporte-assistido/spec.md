# transporte-assistido Specification

## Purpose
Pedidos de transporte assistido para consultas não urgentes: submissão pelo portal ou por canal assistido com regras de antecedência e elegibilidade (UC-01), consulta e filtro do histórico (UC-03), cancelamento e cancelamento tardio (UC-04) e atribuição automática a voluntários pelo motor de matching (UC-05).

## Requirements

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
O sistema SHALL permitir cancelar um pedido de transporte indicando o motivo, passando o pedido a "Cancelado", notificando o voluntário atribuído e libertando-o nesse horário; num pedido de uma série recorrente, SHALL permitir cancelar só essa ocorrência ou essa e as seguintes ainda canceláveis, mantendo as anteriores (BR-08 [CR-01]).

#### Scenario: CT-04.1 Cancelamento liberta o voluntário
- **WHEN** um pedido "Atribuído" a um voluntário, com viagem daqui a 2 dias, é cancelado pelo ator com o motivo "consulta desmarcada"
- **THEN** o pedido fica "Cancelado", o voluntário é notificado e volta a estar disponível nesse horário

#### Scenario: CT-04.3 Cancelar esta e as seguintes de uma série
- **WHEN** a série semanal tem consultas a 04, 11, 18 e 25/01/2027 e o técnico cancela a de 11/01 escolhendo "esta e as seguintes"
- **THEN** as consultas de 11, 18 e 25/01 ficam "Canceladas" e a de 04/01 mantém-se "Pendente de Triagem"

### Requirement: UC-04 Cancelamento tardio
O sistema SHALL marcar como "cancelamento tardio" o cancelamento de um pedido feito a menos de 2 horas da viagem, sendo a hora da viagem a hora de recolha, e SHALL notificar de imediato o voluntário atribuído e o Gestor da IPSS (BR-07 [CR-01]).

#### Scenario: CT-04.2 Cancelamento a 1 hora da viagem é tardio
- **WHEN** um pedido "Atribuído", com viagem (recolha) daqui a 1 hora e consulta daqui a 2 horas, e o ator tenta cancelar
- **THEN** o pedido fica "Cancelado" e marcado como "cancelamento tardio", e o voluntário e o Gestor da IPSS são notificados de imediato

### Requirement: UC-05 Calcular e atribuir voluntário
O sistema SHALL processar os pedidos "Pendente de Triagem" por ordem da hora da consulta e atribuir cada um ao recurso elegível mais próximo do ponto de recolha, notificando-o e passando o pedido a "Atribuído", em menos de 5 segundos por atribuição. São excluídos os recursos não autorizados, indisponíveis, incompatíveis com o grau de mobilidade (os voluntários com veículo próprio não transportam utentes com mobilidade severa) ou com outra missão ativa cuja janela reservada — da hora de recolha até à hora da consulta mais 2 horas — se sobreponha; entre recursos à mesma distância, o sistema SHALL escolher o que tem menos missões concluídas nos últimos 30 dias e, depois, o de identificador mais baixo (BR-02, BR-10, RNF-01).

#### Scenario: CT-05.1 Atribuição ao voluntário mais próximo
- **WHEN** existe um pedido "Pendente de Triagem" de um utente com mobilidade ligeira e dois voluntários autorizados com veículo próprio, disponíveis no horário, a 3 km e a 12 km da recolha, e o motor de matching é acionado
- **THEN** o pedido é atribuído ao voluntário a 3 km, que é notificado, e o estado passa a "Atribuído"

#### Scenario: CT-05.2 Cada atribuição em menos de 5 segundos
- **WHEN** existem 100 pedidos "Pendente de Triagem" e o motor de matching é acionado
- **THEN** cada atribuição é calculada em menos de 5 segundos

#### Scenario: CT-05.3 Mobilidade severa não vai em veículo próprio
- **WHEN** existe um pedido de um utente com mobilidade severa, só há voluntários com veículo próprio disponíveis e o motor de matching é acionado
- **THEN** o pedido não é atribuído a um voluntário com veículo próprio

#### Scenario: CT-05.6 Desempate pelo voluntário com menos missões nos últimos 30 dias
- **WHEN** dois voluntários, Carlos Mendes e Sofia Martins, estão a 3 km da recolha, o Carlos concluiu 4 missões nos últimos 30 dias e a Sofia 1, e o motor de matching é acionado
- **THEN** o pedido é atribuído à Sofia Martins

#### Scenario: CT-05.7 Janela reservada até à consulta + 2 h exclui o voluntário
- **WHEN** o Carlos (3 km) tem uma missão com recolha às 09:45 e consulta às 10:30, um novo pedido no mesmo dia tem recolha às 12:00, o Rui Almeida está a 12 km e o motor de matching é acionado
- **THEN** o novo pedido é atribuído ao Rui Almeida e não ao Carlos

### Requirement: UC-05 Afetação de viatura adaptada de parceiro
O sistema SHALL atribuir os pedidos de utentes com mobilidade severa apenas a viaturas adaptadas — de parceiros, com disponibilidade que cubra a janela reservada e sem manutenção, ou de voluntários com viatura adaptada — mesmo que existam veículos comuns mais próximos, e SHALL notificar o Gestor da IPSS da reserva de uma viatura de parceiro; quando dois pedidos se sobrepõem no mesmo recurso, só o primeiro (por hora da consulta) lhe é atribuído (BR-02, BR-10).

#### Scenario: CT-05.4 Mobilidade severa vai na carrinha adaptada a 8 km e não no carro a 1 km
- **WHEN** o Gervásio Silva tem mobilidade severa, há um voluntário com carro comum a 1 km e a carrinha adaptada AA-11-22 da Câmara Municipal de Aveiro está disponível a 8 km, e o motor de matching é acionado
- **THEN** o pedido é atribuído à carrinha adaptada a 8 km e o carro a 1 km não é considerado

#### Scenario: CT-05.5 Dois pedidos sobrepostos e uma só carrinha
- **WHEN** dois utentes com mobilidade severa têm consultas no mesmo dia às 10:30 e às 11:00 (recolhas às 09:45 e 10:15), há uma só carrinha adaptada disponível e o motor de matching é acionado
- **THEN** o pedido da consulta das 10:30 fica com a carrinha e o outro não é atribuído

### Requirement: UC-05 Reencaminhamento por indisponibilidade da rede
O sistema SHALL, quando o motor de matching não encontra recurso elegível para um pedido, acionar o reencaminhamento para um operador de recurso (UC-07) se faltarem menos de 2 horas para a recolha e o utente não exigir viatura adaptada, e SHALL manter o pedido "Pendente de Triagem" quando faltarem 2 horas ou mais (BR-02, BR-06).

#### Scenario: CT-05.8 Sem rede e recolha daqui a 1h30, o pedido segue para o operador
- **WHEN** a utente tem mobilidade ligeira, nenhum voluntário está disponível, a recolha é daqui a 1h30 e o motor de matching é acionado
- **THEN** o pedido é reencaminhado para o operador de recurso (UC-07)

#### Scenario: CT-05.9 Sem rede e recolha daqui a 2 dias, o pedido fica pendente
- **WHEN** a utente tem mobilidade ligeira, nenhum voluntário está disponível, a recolha é daqui a 2 dias e o motor de matching é acionado
- **THEN** o pedido continua "Pendente de Triagem"
