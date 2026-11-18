# Tasks: UC-11.S1 - Receber Alerta B2B de Fim de Consulta (fluxo básico)

## 1. Backend

- [x] 1.1 Acrescentar o segredo B2B às unidades de saúde e criar a tabela `eventos_b2b`.
- [x] 1.2 Implementar `EventoHospitalarService::receber` (HMAC, idempotência, correlação, notificação, carimbos) e o endpoint `POST /api/v1/b2b/hospital/eventos`.
- [x] 1.3 Criar o comando `simular:fim-consulta {numero}` que envia um evento assinado (ADR-005).

## 2. Frontend

- [x] 2.1 Mostrar na App do Voluntário a notificação de fim de consulta com a ligação "Abrir rota de regresso".

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-11.1 Fim de consulta notifica o voluntário com a rota de regresso` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Teste automático `CT-11.2 Notificação chega à App em menos de 3 segundos` (Pest), com os valores do caso de teste da SRS.
- [x] 3.3 Correr `php artisan test` com todos os testes a passar antes do arquivo.
