# Tasks: UC-01.S4 - Indicar a Hora de Recolha (CR-01)

## 1. Backend

- [x] 1.1 Migration: `data_hora_recolha` nos pedidos; validação BR-07 em `PedidoService::validar`.
- [x] 1.2 Usar a hora de recolha no cálculo do cancelamento tardio (`PedidoService::cancelar`).

## 2. Frontend

- [x] 2.1 Campo "Hora de recolha" no formulário partilhado e hora de recolha no resumo, detalhe, histórico e App do Voluntário.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-01.6 Recolha às 09:45 fica registada` (Pest), com os valores do caso de teste.
- [x] 3.2 Teste automático `CT-01.7 Recolha depois da consulta é recusada` (Pest), com os valores do caso de teste.
- [x] 3.3 Correr `php artisan test` com todos os testes a passar antes do arquivo.
