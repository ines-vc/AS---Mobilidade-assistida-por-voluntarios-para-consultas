Projeto de Análise de Sistemas : Mobilidade assistida por voluntários para consultas

Desenvolvimento de uma Plataforma Digital de Gestão Integrada de Mobilidade Assistida para conectar utentes (idosos ou pessoas com mobilidade reduzida) a voluntários e frotas adaptadas para transporte e acompanhamento em consultas médicas. 

Promotor: Instituição Particular de Solidariedade Social (IPSS)

Âmbito: Aplicação móvel para voluntários, portal web para coordenação e IPSS parceiras (ex.: lares de idosos agendarem viagens), e canal assistido/telefónico para utentes.

Promotor: Instituição Particular de Solidariedade Social

Dinis Carvalho - 125804
Hugo Lopes - 119012
Inês Cardoso - 125738
Guilherme Costa - 125636

Links:

Jira: https://ua-team-1.atlassian.net/jira/software/projects/SCRUM/summary


## Aplicação (1.º e 2.º incrementos)

Código em [`mobiassiste/`](mobiassiste/) — Laravel 13 + Blade/Tailwind + JavaScript nativo; testes com Pest e Playwright (ver [ADR-001](docs/adr/ADR-001-stack.md) e [ADR-002](docs/adr/ADR-002-estrategia-teste.md)). Desenho: [`assets/E5-Desenho.md`](assets/E5-Desenho.md).

Só é preciso Docker:

```sh
cd mobiassiste
cp .env.example .env
docker compose run --rm app sh -c "composer install && php artisan key:generate"
docker compose up                                   # http://localhost:8000/login
docker compose run --rm app php artisan test        # testes de funcionalidade (Pest)
docker compose --profile e2e run --rm e2e           # testes Playwright à API e de ponta a ponta (ADR-002)
docker compose --profile e2e run --rm e2e npx playwright test --grep "CT-05"   # só os de um UC
docker compose exec app php artisan simular:fim-consulta 48213                # simulador do hospital (UC-11)
```

**Contas de teste** (palavra-passe `password`): `tecnico@`, `operador@`, `gestor@`, `voluntario@` (Carlos, 3 km), `voluntario2@` (Rui, 12 km), `benedita@` (utente) e `familiar@` (Joana) — todas em `@mobiassiste.pt`.

| Área | URL | Perfis |
|---|---|---|
| Portal (web) | `/portal` | Técnico Social, Operador e Gestor da IPSS (matching e frota só o Gestor) |
| App do Voluntário (PWA) | `/voluntario` | Condutor Voluntário |
| Área do Utente e Família | `/utente` | Utente, Familiar/Cuidador |
| API REST | `/api/v1` | App do Voluntário, Gestor (matching), Sistema Hospitalar (B2B) |

## Execução local (máquina de referência)

Tudo corre em contentores; não é preciso PHP, Composer nem Node instalados, nem conta, credenciais ou serviços de *cloud*: mapas, hospital e operador Táxi/TVDE são simuladores locais (ADR-005) e os dados são fictícios (`DemoSeeder`).

| | |
|---|---|
| **Máquina de referência** | Ubuntu 24.04.5 LTS (kernel 7.0), AMD Ryzen 7 7735HS (8 núcleos / 16 *threads*), 30 GiB RAM, SSD |
| **Pré-requisitos** | Docker 29.9 e Docker Compose v5.6 |
| **Runtimes (nos contentores)** | PHP 8.5 (imagem `composer:2`), Node 24 (`node:24-alpine`), Playwright 1.65.2 com Chromium (`mcr.microsoft.com/playwright:v1.65.2-noble`) |
| **Processos** | `app`: `php artisan serve` (porta 8000) com SQLite em ficheiro; `assets`: `npm run build` (termina); para os testes de ponta a ponta, `app-e2e` (porta 8001, BD `database/e2e.sqlite`) e `e2e` (Playwright) |

| Recurso | Valor | Tipo |
|---|---|---|
| Imagens Docker | `composer:2` 316 MB, `node:24-alpine` 244 MB, Playwright 3,65 GB (só para os testes) | medido |
| Dependências instaladas | `vendor/` 84 MB, `node_modules/` 107 MB | medido |
| Memória da aplicação em repouso (`app`) | ≈ 67 MiB, CPU ≈ 0 % | medido (`docker stats`, 2026-12-09) |
| Duração dos testes | Pest ≈ 1,5 s (72 testes); Playwright ≈ 60 s (50 testes, sequenciais) | medido |
| Memória durante a suite Playwright | ≈ 1 GiB (Chromium + servidor PHP) | estimativa |
| Primeiro arranque | ≈ 2–5 min (descarga das imagens e dependências; depende da rede) | estimativa |

## Verificação e qualidade

- **Pipeline** (`.github/workflows/ci.yml`), em cada pull request e no `main`: `openspec validate --all --strict`, compilação, Pest e Playwright.
- **Rastreabilidade:** caso de teste da SRS ([`docs/srs/E4b-SRS.md`](docs/srs/E4b-SRS.md)) → *scenario* em `openspec/specs/` → teste Pest e Playwright com o ID no título → resultado no pipeline.
- **Pedidos de alteração:** [`docs/cr/`](docs/cr/). **Lighthouse:** [`docs/qa/`](docs/qa/). **Concorrência do matching (PostgreSQL e SQLite):** [`docs/qa/concorrencia-matching.md`](docs/qa/concorrencia-matching.md) — `docker compose --profile pg run --rm app-pg`.

## Uso de IA

| | |
|---|---|
| **Agentes e modelo** | Claude Code com Claude Opus 5.5 (Iterações 4 e 5); Antigravity na auditoria e alinhamento final da Iteração 4 |
| **OpenSpec** | 1.13.0, perfil predefinido (`propose`/`update`, `apply`, `archive`) |
| **Gerado pelo agente** | rascunhos do E5 e dos ADR, changes OpenSpec, código, testes Pest e Playwright, pipeline, cenários de dados de teste, SRS em Markdown (a partir do PDF) e valores propostos para os casos de teste novos (CT-05.4 a CT-07.1) |
| **Decidido/escrito pelo grupo** | stack e módulos, regras de negócio (BR-01 a BR-10, incluindo as decisões sobre BR-02, BR-04, BR-06 e BR-10), casos de teste da SRS, seleção dos slices do 2.º épico, aceitação do CR-01 com o docente, revisão de cada pull request |
| **Como foi revisto** | cada PR é revisto por outro membro: o delta corresponde à SRS, cada teste usa os valores e o resultado esperado do caso de teste, e falha quando o valor esperado é alterado (ADR-002) |
