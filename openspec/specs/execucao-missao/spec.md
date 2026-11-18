# execucao-missao Specification

## Purpose
Execução da missão de transporte pelo condutor voluntário na App — aceitação, recolha, chegada, regresso e encerramento — com creditação do tempo de serviço no Banco de Tempo (UC-08).

## Requirements

### Requirement: UC-08 Realizar missão de transporte
O sistema SHALL permitir que o voluntário aceite a missão atribuída e registe sequencialmente a recolha, a chegada à unidade de saúde, o regresso e o encerramento, creditando no Banco de Tempo o tempo total de serviço arredondado por excesso a blocos de 15 minutos, com a aceitação concluída em no máximo 3 toques (BR-04, RNF-03).

#### Scenario: CT-08.1 Missão concluída credita 2h15
- **WHEN** um voluntário com uma missão atribuída e o GPS ligado aceita, faz o check-in da recolha e da chegada, faz o regresso e encerra a missão, com 2h10 de duração total
- **THEN** a missão fica "Concluída" e são creditadas 2h15 no Banco de Tempo

#### Scenario: CT-08.2 Aceitação em no máximo 3 toques
- **WHEN** o voluntário recebeu a notificação de uma missão e aceita a missão na App
- **THEN** a aceitação fica concluída em no máximo 3 toques
