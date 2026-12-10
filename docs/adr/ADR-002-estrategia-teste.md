# ADR-002: Estratégia de teste

- **Estado:** Aceite (2026-12-09)
- **Requisitos relacionados:** RT-1 (testável com Playwright), RNF-01, RNF-02, RNF-03, RNF-04
- **ADR relacionados:** ADR-001 (Pest no 1.º incremento), ADR-003 (API REST), ADR-005 (simuladores)

## Contexto
No 1.º incremento cada *scenario* tinha um teste Pest (HTTP no servidor). A Iteração 5 exige que cada caso de teste (CT) da SRS tenha pelo menos um teste Playwright, que cada slice tenha um teste de ponta a ponta e que os testes dos dois incrementos corram no pipeline em cada pull request. O Portal é renderizado no servidor (ADR-003): só a App do Voluntário, o matching e a integração B2B têm API.

## Decisão
Três níveis, todos com o título do teste a começar pelo ID do caso de teste (ex.: `CT-05.4 …`):

| Nível | Ferramenta | Onde | Para quê |
|---|---|---|---|
| Funcionalidade (servidor) | Pest | `mobiassiste/tests/Feature/UCnn/` | Regras de negócio e valores de fronteira (BR-01 a BR-09), com BD em memória e controlo do tempo (`travelTo`). Rápidos; correm primeiro. |
| API | Playwright (`request`) | `mobiassiste/e2e/api/` | Endpoints do contrato `/api/v1` (matching, missões, notificações, B2B): códigos HTTP, JSON e tempos (RNF-01, RNF-04). |
| Ponta a ponta | Playwright (Chromium) | `mobiassiste/e2e/ucNN.spec.ts` | Fluxo principal de cada slice e cada CT pela interface: Portal em *desktop*; App do Voluntário e área do utente em *viewport* de telemóvel (Pixel 7). |

Regras:
- **Cada CT tem pelo menos um teste Playwright** (de ponta a ponta, ou à API quando a regra só é observável por API). As regras do Portal, que não tem API, são verificadas pela interface (Playwright) e no servidor (Pest).
- **Seletores estáveis:** `data-testid` em todos os elementos interativos e resultados.
- **Dados repostos antes de cada teste:** com `APP_ENV=e2e`, a rota de apoio `POST /_e2e/cenario/{nome}` (só existe nesse ambiente; fora do contrato da API) faz `migrate:fresh --seed` e prepara o cenário do CT (`database/seeders/E2E/CenariosE2E.php`). BD própria (`database/e2e.sqlite`), um *worker* só.
- **Tempo:** os cenários criam os dados relativos ao momento atual (ex.: missão com recolha há 2h10 para o CT-08.1), em vez de manipular o relógio do servidor.
- **Sistemas externos** pelos simuladores (ADR-005): o teste assina os eventos B2B como o hospital.
- **Arranque:** `webServer` no `playwright.config.ts` arranca o Laravel (`php artisan serve`, `APP_ENV=e2e`) no CI; localmente, `docker compose --profile e2e run --rm e2e`.

**Pipeline (GitHub Actions, `.github/workflows/ci.yml`)**, em cada *pull request* e em cada integração no `main`: (1) `openspec validate --all --strict`; (2) compilação (`composer install`, `npm ci`, `npm run build`); (3) Pest; (4) Playwright (API + ponta a ponta), com o relatório HTML guardado como artefacto. O `main` está protegido: *pull request* obrigatório, uma aprovação de outro membro e as duas verificações do pipeline a passar.

**Verificação dos testes gerados pelo agente** (antes de aprovar o PR): o título começa pelo ID do CT; os valores e o resultado esperado são os da tabela de casos de teste; a asserção final verifica o resultado esperado (não só que a página abre); o teste falha quando deve (alterar temporariamente o valor esperado e confirmar a falha).

## Alternativas consideradas
- **Só Pest:** rápido, mas não exercita o navegador (JavaScript da PWA, polling, *viewport* móvel) nem cumpre a exigência de Playwright.
- **Só Playwright pela interface:** cobre tudo, mas é mais lento e frágil para valores de fronteira; as regras ficariam dependentes da forma dos ecrãs.
- **API de teste com *factories* por pedido:** mais flexível que cenários nomeados, mas expõe demasiado; os cenários nomeados documentam os dados de cada CT.

## Consequências
- (+) Rastreabilidade: CT (SRS) → *scenario* (OpenSpec) → teste Pest e Playwright com o mesmo ID → resultado no pipeline (`--grep "CT-05"`).
- (+) A aplicação arranca no próprio *job* (SQLite e simuladores): não há dependências externas no CI.
- (−) Os testes de ponta a ponta são sequenciais (BD partilhada); a suite demora alguns minutos.
- (−) A rota de apoio `/_e2e` tem de ficar restrita ao ambiente e2e (verificado em `bootstrap/app.php`).
