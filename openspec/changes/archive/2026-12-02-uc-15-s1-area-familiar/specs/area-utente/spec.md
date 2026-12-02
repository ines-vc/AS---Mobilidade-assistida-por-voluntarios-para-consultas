## ADDED Requirements

### Requirement: UC-15 Área do familiar ou cuidador
O sistema SHALL permitir que o familiar ou cuidador peça transporte, consulte e cancele pedidos e altere o perfil de mobilidade dos utentes a que a IPSS o associou, e SHALL recusar o acesso a utentes não associados (BR-09).

#### Scenario: CT-15.1 Familiar pede transporte para a utente associada
- **WHEN** a familiar Joana Sousa está associada à Benedita e entra na sua área, escolhe a Benedita e pede transporte
- **THEN** o pedido fica "Pendente de Triagem", em nome da Benedita, com a Joana como autora

#### Scenario: CT-15.2 Familiar não acede a utente não associado
- **WHEN** a Joana não está associada ao Gervásio Silva e tenta abrir os pedidos do Gervásio
- **THEN** o acesso é recusado

#### Scenario: CT-15.3 Familiar atualiza o perfil da utente
- **WHEN** a Joana está associada à Benedita (mobilidade ligeira), acrescenta a condicionante "usa andarilho" e guarda
- **THEN** o perfil da Benedita fica atualizado
