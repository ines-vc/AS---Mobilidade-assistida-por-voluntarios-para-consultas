# Tasks: UC-15.S1 - Área do Familiar/Cuidador (CR-03)

## 1. Backend

- [x] 1.1 Migration: `users.utente_id` e tabela `familiar_utente`; perfis `familiar` e `utente`.
- [x] 1.2 BR-09 em `PerfilUtenteService::podeVer` e `utentesVisiveisPara`; canal "app" em `PedidoService::canalPara`.
- [x] 1.3 Seeders: Joana Sousa (familiar da Benedita).

## 2. Frontend

- [x] 2.1 Layout móvel da área do utente e vistas: lista de utentes, histórico, novo pedido, resumo, detalhe e perfil.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-15.1 Familiar pede transporte para a utente associada` (Pest), com os valores do caso de teste.
- [x] 3.2 Teste automático `CT-15.2 Familiar não acede a utente não associado` (Pest), com os valores do caso de teste.
- [x] 3.3 Teste automático `CT-15.3 Familiar atualiza o perfil da utente` (Pest), com os valores do caso de teste.
- [x] 3.4 Correr `php artisan test` com todos os testes a passar antes do arquivo.
