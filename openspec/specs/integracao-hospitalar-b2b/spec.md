# integracao-hospitalar-b2b Specification

## Purpose
Integração B2B com os sistemas hospitalares: receção autenticada de eventos de fim de consulta e notificação imediata do voluntário com a rota de regresso (UC-11).

## Requirements

### Requirement: UC-11 Receber alerta B2B de fim de consulta
O sistema SHALL aceitar eventos autenticados de fim de consulta enviados pelo sistema hospitalar, identificar a missão pelo nº da consulta, notificar o voluntário atribuído com a rota de regresso e registar os carimbos temporais, entregando a notificação na App em menos de 3 segundos (BR-05, RNF-04).

#### Scenario: CT-11.1 Fim de consulta notifica o voluntário com a rota de regresso
- **WHEN** a missão está em curso, a utente está na consulta nº 48213, o voluntário foi libertado e o sistema de gestão de consultas envia o evento autenticado de "fim de consulta" com o nº 48213
- **THEN** o voluntário recebe a notificação push com a rota de regresso e os carimbos temporais ficam registados

#### Scenario: CT-11.2 Notificação chega à App em menos de 3 segundos
- **WHEN** a missão está nas condições do CT-11.1 e o evento de fim de consulta é recebido
- **THEN** a notificação chega à App do voluntário em menos de 3 segundos
