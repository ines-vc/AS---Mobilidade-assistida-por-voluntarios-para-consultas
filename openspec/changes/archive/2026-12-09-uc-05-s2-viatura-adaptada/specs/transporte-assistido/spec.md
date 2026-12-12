## MODIFIED Requirements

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

## ADDED Requirements

### Requirement: UC-05 Afetação de viatura adaptada de parceiro
O sistema SHALL atribuir os pedidos de utentes com mobilidade severa apenas a viaturas adaptadas — de parceiros, com disponibilidade que cubra a janela reservada e sem manutenção, ou de voluntários com viatura adaptada — mesmo que existam veículos comuns mais próximos, e SHALL notificar o Gestor da IPSS da reserva de uma viatura de parceiro; quando dois pedidos se sobrepõem no mesmo recurso, só o primeiro (por hora da consulta) lhe é atribuído (BR-02, BR-10).

#### Scenario: CT-05.4 Mobilidade severa vai na carrinha adaptada a 8 km e não no carro a 1 km
- **WHEN** o Gervásio Silva tem mobilidade severa, há um voluntário com carro comum a 1 km e a carrinha adaptada AA-11-22 da Câmara Municipal de Aveiro está disponível a 8 km, e o motor de matching é acionado
- **THEN** o pedido é atribuído à carrinha adaptada a 8 km e o carro a 1 km não é considerado

#### Scenario: CT-05.5 Dois pedidos sobrepostos e uma só carrinha
- **WHEN** dois utentes com mobilidade severa têm consultas no mesmo dia às 10:30 e às 11:00 (recolhas às 09:45 e 10:15), há uma só carrinha adaptada disponível e o motor de matching é acionado
- **THEN** o pedido da consulta das 10:30 fica com a carrinha e o outro não é atribuído
