## ADDED Requirements

### Requirement: UC-15 Área do utente
O sistema SHALL permitir que o utente com conta peça transporte para si, consulte e cancele apenas os seus pedidos e altere o seu perfil de mobilidade (BR-09).

#### Scenario: CT-15.4 Utente pede transporte para si
- **WHEN** a Benedita tem conta de utente, entra na sua área e pede transporte para si
- **THEN** o pedido fica "Pendente de Triagem" em nome dela

#### Scenario: CT-15.5 Utente vê só os seus pedidos e cancela um
- **WHEN** a Benedita tem 2 pedidos e o Gervásio tem 1, e a Benedita abre a sua área e cancela um dos pedidos
- **THEN** vê apenas os seus 2 pedidos e o cancelado fica "Cancelado"
