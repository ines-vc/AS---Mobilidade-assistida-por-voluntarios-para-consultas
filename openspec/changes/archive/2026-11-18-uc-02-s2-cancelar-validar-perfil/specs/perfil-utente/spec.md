## ADDED Requirements

### Requirement: UC-02 Cancelar alteração e validar campos do perfil
O sistema SHALL manter os dados anteriores do perfil quando o técnico cancela a edição e SHALL recusar a gravação, indicando o campo em falta, quando um campo obrigatório do perfil não está preenchido.

#### Scenario: CT-02.2 Cancelar mantém os dados anteriores
- **WHEN** o técnico alterou o grau de mobilidade, ainda não guardou e seleciona "Cancelar"
- **THEN** o perfil mantém os dados anteriores, sem nenhuma alteração

#### Scenario: CT-02.3 Morada de recolha em falta não é guardada
- **WHEN** o técnico está a editar um perfil, apaga a morada de recolha (campo obrigatório) e tenta guardar
- **THEN** o sistema não guarda e indica o campo em falta
