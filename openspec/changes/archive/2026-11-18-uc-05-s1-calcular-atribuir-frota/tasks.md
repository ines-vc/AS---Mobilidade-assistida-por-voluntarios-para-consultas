# Tasks: UC-05.S1 - Calcular e Atribuir Voluntário (fluxo básico)

## 1. Backend

- [x] 1.1 Criar migrations e modelos `Voluntario` e `Missao` (estado, distância, carimbos temporais).
- [x] 1.2 Criar a interface `MapsGateway` e o `SimuladorMaps` (Haversine) registados no service container (ADR-005).
- [x] 1.3 Implementar `MatchingService::executar` (elegibilidade, BR-02, pontuação por distância, criação da missão, notificação).

## 2. Frontend

- [x] 2.1 Ecrã do Gestor com os pedidos pendentes, botão "Executar matching" e resultado das atribuições.
- [x] 2.2 Endpoint `POST /api/v1/matching/execucoes` para acionamento por API.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-05.1 Atribuição ao voluntário mais próximo` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Teste automático `CT-05.2 Cada atribuição em menos de 5 segundos` (Pest), com os valores do caso de teste da SRS.
- [x] 3.3 Teste automático `CT-05.3 Mobilidade severa não vai em veículo próprio` (Pest), com os valores do caso de teste da SRS.
- [x] 3.4 Correr `php artisan test` com todos os testes a passar antes do arquivo.
