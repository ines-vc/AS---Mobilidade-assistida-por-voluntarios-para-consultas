# frota-parceiros Specification

## Purpose
Calendário das viaturas adaptadas dos parceiros (Municípios, IPSS, Bombeiros): períodos de disponibilidade, bloqueios para manutenção e deteção de conflitos de horário, usados pelo matching (UC-06).

## Requirements

### Requirement: UC-06 Definir disponibilidade da frota de parceiros
O sistema SHALL permitir que o Gestor da IPSS defina, para uma viatura adaptada de um parceiro, períodos de disponibilidade com dia, hora de início e hora de fim, ficando o período registado no calendário da viatura.

#### Scenario: CT-06.1 Disponibilidade da carrinha fica no calendário
- **WHEN** o Gestor da IPSS define, para a carrinha adaptada AA-11-22 da Câmara Municipal de Aveiro, a disponibilidade de 15/01/2027 das 08:00 às 18:00
- **THEN** o período fica registado no calendário da viatura
