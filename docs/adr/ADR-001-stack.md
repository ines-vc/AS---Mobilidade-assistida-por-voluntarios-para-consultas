# ADR-001: Stack tecnológica e ferramenta de testes do 1.º incremento

- **Estado:** Proposto (2026-11-18)
- **Requisitos relacionados:** RNF-02, RNF-05, RT-1 (testável com Playwright)

## Contexto
Precisamos de uma aplicação web (Portal Web + App do Voluntário em PWA) com API REST para a integração B2B, desenvolvida por 4 pessoas num semestre. A aplicação tem de ser testável com Playwright e cada *scenario* do OpenSpec precisa de um teste automático no 1.º incremento.

## Decisão
- **Backend:** PHP ≥ 8.3 + Laravel 13 (rotas, Eloquent ORM, *migrations*, *seeders*, validação, Sanctum, encriptação).
- **Frontend:** Blade (renderização no servidor) + Tailwind CSS + JavaScript nativo. A App do Voluntário é uma PWA (manifest + service worker).
- **Base de dados:** PostgreSQL. SQLite em memória nos testes e SQLite em ficheiro no desenvolvimento local.
- **Testes (1.º incremento):** Pest 5 (testes de funcionalidade HTTP e de API, com `RefreshDatabase`). Cada teste começa pelo ID do caso de teste (ex.: `test('CT-01.1 Agendamento válido fica Pendente de Triagem', ...)`). Playwright para testes de ponta a ponta na Iteração 5.

## Alternativas consideradas
- **Node/TypeScript (Express/Fastify + React):** uma só linguagem e Playwright nativo, mas obriga a duas *codebases* (SPA + API) e a mais configuração inicial.
- **Python (FastAPI + React):** bom para o algoritmo de matching, mas o grupo tem menos experiência e também obriga a uma SPA à parte.
- **Java (Spring Boot):** robusto, mas o esqueleto é mais pesado para o prazo da iteração.
- **PHP sem framework:** sem ORM, *migrations* nem testes integrados; muito código repetido.

## Consequências
- (+) Esqueleto funcional rápido: um pedido atravessa as rotas, os *controllers*, os serviços e a BD desde o primeiro dia.
- (+) HTML gerado no servidor, com `data-testid` estáveis e BD reposta por teste, o que facilita o Playwright.
- (+) Encriptação AES-256 de campos com os *casts* `encrypted` (ADR-007).
- (−) Uma futura app nativa teria de consumir a API REST (já prevista no ADR-003).
- Ambiente de desenvolvimento em Docker (`mobiassiste/compose.yaml`, imagens `composer:2` e `node:24-alpine`): ninguém do grupo precisa de instalar PHP ou Node.
- (−) O `lockForUpdate()` não tem efeito em SQLite. Mitigação: a ligação SQLite usa `transaction_mode = IMMEDIATE` e `busy_timeout = 5000`, que serializam as transações; a experiência `docs/qa/concorrencia-matching.md` mostra o mesmo resultado em SQLite e PostgreSQL.
- (−) As diferenças entre SQLite (testes) e PostgreSQL (produção) obrigam a evitar SQL específico de cada SGBD.
