# perfil-utente Specification

## Purpose
Perfil do utente com grau de mobilidade, condicionantes físicas/médicas e morada de recolha, usado pelo matching para escolher o transporte adequado (UC-02).

## Requirements

### Requirement: UC-02 Gerir perfil do utente e mobilidade
O sistema SHALL permitir que o técnico social altere e guarde o grau de mobilidade e as condicionantes físicas de um utente, ficando o perfil atualizado visível na consulta seguinte do perfil (BR-02).

#### Scenario: CT-02.1 Alteração do grau de mobilidade fica guardada
- **WHEN** o perfil do utente Gervásio Silva tem mobilidade "moderada" e o técnico altera para "severa – cadeira de rodas não dobrável, requer rampa" e guarda
- **THEN** o perfil fica guardado com a nova condicionante, visível na próxima consulta do perfil

### Requirement: UC-02 Cancelar alteração e validar campos do perfil
O sistema SHALL manter os dados anteriores do perfil quando o técnico cancela a edição e SHALL recusar a gravação, indicando o campo em falta, quando um campo obrigatório do perfil não está preenchido.

#### Scenario: CT-02.2 Cancelar mantém os dados anteriores
- **WHEN** o técnico alterou o grau de mobilidade, ainda não guardou e seleciona "Cancelar"
- **THEN** o perfil mantém os dados anteriores, sem nenhuma alteração

#### Scenario: CT-02.3 Morada de recolha em falta não é guardada
- **WHEN** o técnico está a editar um perfil, apaga a morada de recolha (campo obrigatório) e tenta guardar
- **THEN** o sistema não guarda e indica o campo em falta
