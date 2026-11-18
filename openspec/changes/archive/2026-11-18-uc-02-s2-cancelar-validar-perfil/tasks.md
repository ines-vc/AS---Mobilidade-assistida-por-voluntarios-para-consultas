# Tasks: UC-02.S2 - Cancelar Alteração e Validar Perfil (A1 + E1)

## 1. Backend

- [x] 1.1 Validar os campos obrigatórios em `PerfilUtenteService::atualizar` (Form Request) sem alterar o registo em caso de erro.

## 2. Frontend

- [x] 2.1 Botão "Cancelar" na edição do perfil e mensagens de erro junto aos campos.

## 3. Testes (um por scenario)

- [x] 3.1 Teste automático `CT-02.2 Cancelar mantém os dados anteriores` (Pest), com os valores do caso de teste da SRS.
- [x] 3.2 Teste automático `CT-02.3 Morada de recolha em falta não é guardada` (Pest), com os valores do caso de teste da SRS.
- [x] 3.3 Correr `php artisan test` com todos os testes a passar antes do arquivo.
