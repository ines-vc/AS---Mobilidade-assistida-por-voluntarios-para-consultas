# frota-parceiros Specification

## Purpose
Calendário das viaturas adaptadas dos parceiros (Municípios, IPSS, Bombeiros): períodos de disponibilidade, bloqueios para manutenção e deteção de conflitos de horário, usados pelo matching (UC-06).

## Requirements

### Requirement: UC-06 Definir disponibilidade da frota de parceiros
O sistema SHALL permitir que o Gestor da IPSS defina, para uma viatura adaptada de um parceiro, períodos de disponibilidade com dia, hora de início e hora de fim, ficando o período registado no calendário da viatura.

#### Scenario: CT-06.1 Disponibilidade da carrinha fica no calendário
- **WHEN** o Gestor da IPSS define, para a carrinha adaptada AA-11-22 da Câmara Municipal de Aveiro, a disponibilidade de 15/01/2027 das 08:00 às 18:00
- **THEN** o período fica registado no calendário da viatura

### Requirement: UC-06 Bloquear para manutenção e detetar conflitos de horário
O sistema SHALL permitir que o Gestor da IPSS bloqueie uma viatura adaptada para manutenção, ficando indisponível nesse período mesmo que tenha disponibilidade definida, e SHALL recusar um período de disponibilidade que se sobreponha a outro da mesma viatura, indicando o período em conflito.

#### Scenario: CT-06.2 Manutenção torna a carrinha indisponível nesse dia
- **WHEN** a carrinha AA-11-22 tem disponibilidade em 15/01/2027 das 08:00 às 18:00 e o Gestor da IPSS a bloqueia para manutenção nesse dia
- **THEN** a carrinha fica "Em manutenção" e indisponível às 10:30 desse dia

#### Scenario: CT-06.3 Disponibilidade sobreposta é recusada com o conflito
- **WHEN** já existe disponibilidade da carrinha AA-11-22 em 15/01/2027 das 08:00 às 18:00 e o Gestor da IPSS define das 12:00 às 20:00 no mesmo dia
- **THEN** o sistema recusa e indica o conflito com o período 08:00–18:00
