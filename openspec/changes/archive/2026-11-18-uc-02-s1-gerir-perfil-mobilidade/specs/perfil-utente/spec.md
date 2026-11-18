## ADDED Requirements

### Requirement: UC-02 Gerir perfil do utente e mobilidade
O sistema SHALL permitir que o técnico social altere e guarde o grau de mobilidade e as condicionantes físicas de um utente, ficando o perfil atualizado visível na consulta seguinte do perfil (BR-02).

#### Scenario: CT-02.1 Alteração do grau de mobilidade fica guardada
- **WHEN** o perfil do utente Gervásio Silva tem mobilidade "moderada" e o técnico altera para "severa – cadeira de rodas não dobrável, requer rampa" e guarda
- **THEN** o perfil fica guardado com a nova condicionante, visível na próxima consulta do perfil
