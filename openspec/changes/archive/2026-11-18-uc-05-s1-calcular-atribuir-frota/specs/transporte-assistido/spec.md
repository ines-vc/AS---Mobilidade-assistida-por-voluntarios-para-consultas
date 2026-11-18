## ADDED Requirements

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
