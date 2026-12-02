# area-utente Specification

## Purpose
Área do utente e do familiar/cuidador na aplicação: pedir, consultar e cancelar transportes e manter o perfil de mobilidade, com acesso limitado ao próprio utente ou aos utentes associados pela IPSS (UC-15, BR-09).

## Requirements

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

### Requirement: UC-15 Área do utente
O sistema SHALL permitir que o utente com conta peça transporte para si, consulte e cancele apenas os seus pedidos e altere o seu perfil de mobilidade (BR-09).

#### Scenario: CT-15.4 Utente pede transporte para si
- **WHEN** a Benedita tem conta de utente, entra na sua área e pede transporte para si
- **THEN** o pedido fica "Pendente de Triagem" em nome dela

#### Scenario: CT-15.5 Utente vê só os seus pedidos e cancela um
- **WHEN** a Benedita tem 2 pedidos e o Gervásio tem 1, e a Benedita abre a sua área e cancela um dos pedidos
- **THEN** vê apenas os seus 2 pedidos e o cancelado fica "Cancelado"
