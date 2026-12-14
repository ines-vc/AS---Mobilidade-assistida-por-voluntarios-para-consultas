# E6: Relatório de verificação

| | |
|---|---|
| **Projeto** | MobiAssiste — Mobilidade assistida por voluntários para consultas |
| **Grupo** | Dinis Carvalho [125804], Hugo Lopes [119012], Inês Cardoso [125738], Guilherme Costa [125636] |
| **Data/versão** | 2026/12/14, v1.1 — versão final após integração dos PR #6–#21 e tag `v0.2` |
| **Sumário** | O MobiAssiste tem dois incrementos implementados: o 1.º (épico #1, pedidos, perfis, matching por voluntários, missão na App e alerta B2B) e o 2.º (épico #2, frota adaptada de parceiros e operador de recurso Táxi/TVDE), mais o pedido de alteração CR-01. Os 43 casos de teste da SRS têm cada um um teste Pest e pelo menos um teste Playwright (API ou ponta a ponta); 72 testes Pest e 50 testes Playwright passam, incluindo os casos de fronteira levantados pelo docente. O pipeline corre a validação OpenSpec, os testes e uma experiência de concorrência em PostgreSQL em cada pull request. Os testes encontraram um defeito no polling de notificações e uma fragilidade do SQLite sob concorrência, ambos corrigidos. |

## Controlo de versões

| Data | Autor(es) | Descrição da alteração |
|---|---|---|
| 2026/12/10 | Grupo | v0.1 — rascunho: estado da implementação, verificação, resultados locais e limitações. |
| 2026/12/13 | Grupo | v1.0 — versão final: resultados do pipeline nos PR #8–#19, `git shortlog`, proteção do `main` e tag `v0.2`. |
| 2026/12/14 | Grupo | v1.1 — correção do registo da integração (datas da proteção do `main` e forma como os PR #6–#19 foram integrados), PR #20 e #21, `git shortlog` atualizado e limpeza de texto duplicado. |

---

## 1 Estado da implementação

### 1.1 Slices implementados

| Épico | Slice | Valor entregue | Estado | Change OpenSpec | JIRA |
|---|---|---|---|---|---|
| #1 | UC-01.S1–S3 | Pedido de transporte, canal assistido, antecedência < 24 h | Implementado | `uc-01-s1`, `uc-01-s2`, `uc-01-s3` | SCRUM-30 |
| #1 | UC-01.S4–S5 **(CR-01)** | Hora de recolha calculada; consultas recorrentes | Implementado | `uc-01-s4`, `uc-01-s5`, `cr-01-hora-recolha`, `cr-01-calculo-recolha` | SCRUM-43 |
| #1 | UC-02.S1–S2 | Perfil de mobilidade (guardar, cancelar, validar) | Implementado | `uc-02-s1`, `uc-02-s2` | — |
| #1 | UC-03.S1–S2 | Histórico, filtro e lista vazia | Implementado | `uc-03-s1`, `uc-03-s2` | — |
| #1 | UC-04.S1–S2 | Cancelamento, cancelamento tardio e de uma série | Implementado | `uc-04-s1`, `uc-04-s2`, CR-01 | — |
| #1 | UC-05.S1 | Atribuição automática a voluntário (BR-10) | Implementado | `uc-05-s1`, revisto em `uc-05-s2` | SCRUM-31 |
| #1 | UC-08.S1 | Missão na App do Voluntário e crédito de horas | Implementado | `uc-08-s1` | SCRUM-32 |
| #1 | UC-11.S1 | Alerta B2B de fim de consulta | Implementado | `uc-11-s1` | SCRUM-33 |
| #1 | UC-15.S1–S2 | Área do familiar/cuidador e do utente | Implementado | `uc-15-s1`, `uc-15-s2` | — |
| #2 | UC-05.S2 | Viatura adaptada para mobilidade severa | Implementado | `uc-05-s2-viatura-adaptada` | SCRUM-35 |
| #2 | UC-05.S3 + UC-07.S1 | Sem rede, reencaminhamento para Táxi/TVDE | Implementado | `uc-05-s3-uc-07-s1-operador-recurso` | SCRUM-37, SCRUM-39 |
| #2 | UC-06.S1–S2 | Disponibilidade, manutenção e conflitos da frota | Implementado | `uc-06-s1`, `uc-06-s2` | SCRUM-36, SCRUM-38 |
| #2 | UC-07.S2 | Recusa do operador de recurso | **Adiado** | — | SCRUM-40 |

O estado do sistema está em `openspec/specs/` (7 capabilities: `transporte-assistido`, `perfil-utente`, `execucao-missao`, `integracao-hospitalar-b2b`, `area-utente`, `frota-parceiros`, `operador-recurso`), validado com `openspec validate --all --strict`.

### 1.2 Pedido de alteração CR-01

Registo em `docs/cr/CR-01.md` (pedido do promotor no SCRUM-43): consultas recorrentes e cálculo automático da hora de recolha. A hora de recolha passou a ser calculada (consulta − 15 min − tempo de viagem a 30 km/h, por excesso a 5 min) e só pode ser antecipada; sem localização da morada, é indicada à mão e o pedido fica "Sob Validação da IPSS". Os requirements de UC-01 e UC-04 foram alterados com `MODIFIED`; os casos de teste CT-01.1, CT-01.6, CT-01.7, CT-01.8 e CT-04.2 foram atualizados segundo a SRS 2.2, e foram acrescentados CT-01.11, CT-01.12 e CT-04.3.

### 1.3 Como correr

Ver `README.md` (máquina de referência, contas de teste e comandos). Só é preciso Docker: `docker compose up` (aplicação), `docker compose run --rm app php artisan test` (Pest), `docker compose --profile e2e run --rm e2e` (Playwright) e `docker compose --profile pg run --rm app-pg` (concorrência em PostgreSQL).

## 2 Como foi verificado

### 2.1 Estratégia (ADR-002)

| Nível | Ferramenta | O que verifica |
|---|---|---|
| Funcionalidade (servidor) | Pest — `mobiassiste/tests/Feature/UCnn/` | Regras de negócio e valores de fronteira, com a BD em memória e o tempo controlado |
| API | Playwright `request` — `mobiassiste/e2e/api/` | Endpoints `/api/v1` (matching, missões, notificações, B2B): códigos HTTP, JSON e tempos |
| Ponta a ponta | Playwright (Chromium) — `mobiassiste/e2e/` | Fluxo de cada slice pela interface: Portal em *desktop*; App do Voluntário e área do utente em telemóvel |

Convenções: o título de cada teste começa pelo ID do caso de teste (`npx playwright test --grep "CT-05"`); seletores `data-testid`; dados repostos antes de cada teste por cenários nomeados (`/_e2e/cenario/{nome}`, só com `APP_ENV=e2e`); sistemas externos por simuladores (ADR-005).

### 2.2 Ciclo de integração contínua

`.github/workflows/ci.yml`, em cada *pull request* e em cada integração no `main`:

| Job | Verificações |
|---|---|
| OpenSpec | `openspec validate --all --strict` |
| Compilação e testes | `composer install`, `npm ci`, `npm run build`, Pest, Playwright (a aplicação arranca no próprio *job*); relatório HTML como artefacto |
| Concorrência do matching | Duas atribuições simultâneas do mesmo voluntário, em PostgreSQL 17 e em SQLite |

Proteção do `main` (*ruleset* `main-protection`, ativo desde 13/12/2026): *pull request* obrigatório com uma aprovação de outro membro, os três *jobs* acima obrigatórios, sem *force-push* e sem apagar o ramo. Cada change entra num ramo próprio; o arquivo da change (`openspec archive`) é o último commit do ramo.

**Como os PRs da Iteração 5 foram integrados.** Os PRs #6 e #7 foram integrados a 10/12. Os PRs #8–#19 foram abertos como ramos empilhados (cada um sobre o anterior, porque as changes dependem umas das outras) e, à espera de revisão, foram integrados de uma só vez a 12/12 com o *merge* do #19 — o GitHub marca os PRs anteriores como integrados porque os seus commits passam a estar no `main`. Todos estes PRs tinham o pipeline verde, mas foram integrados **antes de a proteção do `main` estar ativa e sem aprovação registada no GitHub**. A partir do #20 a integração exige uma aprovação.

| PR | Título | Integrado | Pipeline | Aprovação no GitHub |
|---|---|---|---|---|
| [#6](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/6) | Iteração 5: ADR-002, Playwright (API + e2e) e pipeline CI | 10/12 | ✅ | — (antes da proteção) |
| [#7](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/7) | SRS em Markdown com o 2.º épico e registo do CR-01 | 10/12 | ✅ | — (antes da proteção) |
| [#8](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/8) | CR-01 Hora de recolha (`MODIFIED` UC-01 e UC-04) | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#9](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/9) | UC-06.S1 Definir a disponibilidade da frota de parceiros | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#10](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/10) | UC-06.S2 Manutenção e conflitos de horário | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#11](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/11) | UC-05.S2 Viatura adaptada de parceiro (MOBI-03) | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#12](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/12) | UC-05.S3 + UC-07.S1 Reencaminhamento para operador de recurso | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#13](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/13) | E5 v1.1: ADR-002, módulos do 2.º incremento e mapeamento | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#14](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/14) | Relatórios Lighthouse e README da Iteração 5 | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#15](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/15) | Documentação alinhada com o feedback MOBI-02, MOBI-03 e MOBI-05 | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#16](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/16) | CR-01: cálculo automático da recolha e recorrência no UC-01 | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#17](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/17) | Concorrência do matching em PostgreSQL e SQLite | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#18](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/18) | E6 – Relatório de verificação (v0.1) | 12/12, com o #19 | ✅ | — (antes da proteção) |
| [#19](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/19) | Casos de fronteira das perguntas do docente | 12/12 | ✅ | — (antes da proteção) |
| [#20](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/20) | E6 v1.0: proteção do `main`, PRs integrados e contribuições | 13/12 | ✅ | ✅ 1 aprovação |
| [#21](https://github.com/ines-vc/AS---Mobilidade-assistida-por-voluntarios-para-consultas/pull/21) | Atualização da interface (ícones, manifest, layouts) | 14/12 | ✅ | ✅ 1 aprovação |

**Proteção do `main` (*ruleset* `main-protection`):**

![Estado e alvo do ruleset main-protection](../docs/qa/protecao_main_estado.jpeg)
![Regras de pull request e status checks](../docs/qa/protecao_main_regras_pr.jpeg)
![Regras de ciclo de vida do branch](../docs/qa/protecao_main_lifecycle.jpeg)

**Contribuições (`git shortlog -sn` no `main` a 14/12/2026, antes do #21):**

```text
    37	Hugo
    28	Dinis Carvalho
    11	ines-vc
     6	Guilherme Costa
     6	Hugo Lopes
     5	GUILHERME
     3	dinismarques-ua
```

Os nomes repetidos são o mesmo membro com configurações de Git diferentes: Hugo Lopes = `Hugo` + `Hugo Lopes`; Dinis Carvalho = `Dinis Carvalho` + `dinismarques-ua`; Guilherme Costa = `Guilherme Costa` + `GUILHERME`; Inês Cardoso = `ines-vc`. A contagem inclui os commits de *merge*.

### 2.3 Revisão dos testes gerados pelo agente

Na revisão de cada PR, o revisor confirma que o título do teste começa pelo ID do CT, que os valores e o resultado esperado são os da SRS, que a asserção final verifica o resultado (e não só que a página abre) e que o teste falha quando deve. Exemplos de testes de mutação feitos: com a margem de recolha a 20 min, CT-01.11 e CT-01.8 falham; sem a correção do polling, o teste de regressão do UC-11 falha.

## 3 Resultados

### 3.1 Casos de teste

Execução local na máquina de referência (2026-12-09), num *checkout* limpo de cada etapa e no estado final: **72 testes Pest (509 asserções) e 50 testes Playwright, todos a passar**. Dos 72 Pest, 43 correspondem aos casos de teste e 29 são verificações adicionais (esqueleto, acesso por perfil, transições fora de ordem, assinatura B2B inválida, regressões e casos de fronteira — secção 3.3); dos 50 Playwright, 46 cobrem casos de teste e 4 são adicionais.

| UC | Casos de teste | Pest | Playwright (ponta a ponta) | Playwright (API) | Resultado |
|---|---|---|---|---|---|
| UC-01 | CT-01.1–CT-01.12 | `UC01/*` | `uc01.spec.ts`, `cr01.spec.ts` | — | 12/12 ✅ |
| UC-02 | CT-02.1–CT-02.3 | `UC02/*` | `uc02.spec.ts` | — | 3/3 ✅ |
| UC-03 | CT-03.1–CT-03.3 | `UC03/*` | `uc03.spec.ts` | — | 3/3 ✅ |
| UC-04 | CT-04.1–CT-04.3 | `UC04/*` | `uc04.spec.ts`, `cr01.spec.ts` | — | 3/3 ✅ |
| UC-05 | CT-05.1–CT-05.9 | `UC05/*`, `UC07/*` | `uc05.spec.ts`, `uc07.spec.ts` | `uc05.api.spec.ts` (CT-05.2, 05.6, 05.7) | 9/9 ✅ |
| UC-06 | CT-06.1–CT-06.3 | `UC06/*` | `uc06.spec.ts` | — | 3/3 ✅ |
| UC-07 | CT-07.1 | `UC07/*` | `uc07.spec.ts` | — | 1/1 ✅ |
| UC-08 | CT-08.1–CT-08.2 | `UC08/*` | `uc08.spec.ts` | `uc08.api.spec.ts` | 2/2 ✅ |
| UC-11 | CT-11.1–CT-11.2 | `UC11/*` | `uc11.spec.ts` | `uc11.api.spec.ts` | 2/2 ✅ |
| UC-15 | CT-15.1–CT-15.5 | `UC15/*` | `uc15.spec.ts` | — | 5/5 ✅ |
| **Total** | **43** | **43** | | | **43/43** |

RNF medidos nos testes: RNF-01 (cada atribuição < 5 s com 100 pedidos — CT-05.2), RNF-02 (confirmação < 2 s — CT-01.2), RNF-03 (aceitação com 1 toque — CT-08.2), RNF-04 (notificação na App < 3 s — CT-11.2).

**Resultados no pipeline (GitHub Actions):** todos os PRs `#6` a `#21` passaram em todos os *jobs* do pipeline antes do *merge* no `main` — OpenSpec e Compilação e testes (Pest + Playwright) desde o #6, e Concorrência do matching (PostgreSQL 17 e SQLite) desde o #17, o PR que criou esse *job*.

### 3.2 Defeitos encontrados pela verificação

| # | Onde | Defeito | Como foi encontrado | Correção |
|---|---|---|---|---|
| 1 | UC-11, polling de notificações | Uma notificação criada no mesmo segundo do último polling nunca chegava à App (`created_at` ao segundo vs `desde` com milissegundos) — risco para o RNF-04 | Testes Playwright CT-11.1 e CT-11.2 a falhar | Comparação desde o início do segundo e deduplicação por id na App; teste de regressão Pest (confirmado que falha sem a correção) |
| 2 | UC-05, matching em SQLite | Duas atribuições simultâneas: a segunda não esperava, escolhia o mesmo voluntário e falhava com `database is locked` (vencedor aleatório) | Experiência de concorrência (`docs/qa/concorrencia-matching.md`), pedida no SCRUM-31 | Ligação SQLite com `transaction_mode = IMMEDIATE` e `busy_timeout = 5000`; em PostgreSQL o `FOR UPDATE` já garantia a espera |
| 3 | Especificação | Os scenarios de 4 changes do 1.º incremento usavam os IDs dos CT com outro significado (MOBI-01) | Revisão contra a SRS | Specs reescritas a partir da SRS 3.6 |

### 3.3 Casos de fronteira (perguntas do docente no JIRA)

Os comentários do docente (SCRUM-31, SCRUM-41 e SCRUM-43) perguntavam por situações que os casos de teste da SRS não cobriam. Foram verificadas com testes adicionais (`tests/Feature/UC01/FronteirasCR01Test.php` e `tests/Feature/UC05/FronteirasJanelaTest.php`), todos a passar:

| Pergunta | Verificação | Resultado |
|---|---|---|
| A antecedência de 24 h é verificada em cada ocorrência? (SCRUM-43) | Série semanal cuja primeira consulta é daqui a 23h30 | Só a primeira fica "Sob Validação da IPSS"; as seguintes ficam "Pendente de Triagem" |
| Como se preserva o canal assistido? (SCRUM-41, SCRUM-43) | Série de 4 consultas registada pelo operador da IPSS | As 4 ficam com canal "assistido" e o operador como autor |
| Exemplos de fronteira da recolha (SCRUM-43) | Recolha igual à calculada (10:10) e um minuto depois (10:11) | 10:10 aceite como "calculada"; 10:11 recusada |
| Exemplos de fronteira da série (SCRUM-43) | Data-limite igual à primeira consulta; exatamente 12 meses; 12 meses e 1 dia | 1 pedido; 13 pedidos; recusada |
| Condição de fronteira da janela (SCRUM-31) | Recolha exatamente no fim da janela anterior (12:30) e um minuto antes (12:29) | 12:30 não é conflito; 12:29 é conflito |
| E se a missão anterior terminar antes? (SCRUM-31) | Missão anterior "Concluída" ou "Cancelada" dentro da janela | O voluntário volta a ser elegível |
| E se a consulta se atrasar? (SCRUM-31) | — | Não tratado: a janela é fixa (limitação, secção 4) |

### 3.4 Concorrência (SCRUM-31)

Dois processos atribuem em simultâneo dois pedidos com janelas sobrepostas, com um só voluntário disponível. Em PostgreSQL 17 e em SQLite (depois da correção), 3 execuções cada: o segundo processo espera ≈ 1,5 s pela transação do primeiro, não atribui o mesmo voluntário e não dá erro — uma só missão, um pedido "Atribuído" e o outro "Pendente de Triagem". Detalhes e resultados antes da correção em `docs/qa/concorrencia-matching.md`.

### 3.5 Qualidade da aplicação web (Lighthouse)

Lighthouse 13.7 (modo *Navigation*, perfil limpo), sobre a aplicação local e autenticada. Relatórios em `docs/qa/`.

| Página | Modo | Desempenho | Acessibilidade | Boas práticas | SEO | LCP |
|---|---|---|---|---|---|---|
| Portal — formulário "Solicitar transporte" | Desktop | 100 | 100 | 100 | 91 | 0,2 s |
| App do Voluntário — "As minhas missões" | Telemóvel | 100 | 100 | 100 | 91 | 0,6 s |
| Área do Utente — pedidos da utente | Telemóvel | 100 | 100 | 100 | 91 | 0,6 s |

Relação com os RNF: tempos de carregamento bem abaixo dos 2 s do RNF-02; sem falhas de acessibilidade detetáveis automaticamente (restrição WCAG 2.1 AA). Melhorias identificadas: cache dos recursos estáticos e compressão no servidor de produção, CSS que bloqueia a renderização (impacto pequeno), *meta description*. Os valores são indicativos (servidor de desenvolvimento do PHP, uma máquina).

### 3.6 Rastreabilidade (exemplo)

CT-05.4 (SRS 3.6: mobilidade severa, carro comum a 1 km, carrinha adaptada a 8 km) → *scenario* "CT-05.4 …" em `openspec/specs/transporte-assistido/spec.md` (requirement *UC-05 Afetação de viatura adaptada de parceiro*) → testes `tests/Feature/UC05/ViaturaAdaptadaTest.php` e `e2e/uc05.spec.ts` com o mesmo ID → código em `app/Modules/Matching/Services/MatchingService.php` (`elegiveis`, BR-02/BR-10) → change `uc-05-s2-viatura-adaptada` → JIRA SCRUM-35.

## 4 Limitações (face às metas do projeto)

| Limitação | Impacto | O que falta |
|---|---|---|
| Janela reservada fixa (consulta + 2 h) | Se uma consulta se atrasar, o voluntário pode ficar ocupado para além da janela e receber uma missão seguinte sobreposta | Atualizar a janela com o alerta B2B de fim de consulta (UC-11) e reatribuir |
| UC-07.S2 (recusa do operador) adiado | O simulador aceita sempre; uma recusa deixaria o pedido pendente sem alerta | Slice UC-07.S2 e o seu CT |
| Épicos #3 e #4 não implementados | Sem extrato do Banco de Tempo, vouchers, credenciação de voluntários, check-in GPS na unidade, dashboard de KPIs | Incrementos seguintes |
| Sistemas externos simulados | Distâncias em linha reta; hospital e operador Táxi/TVDE simulados; sem push nativo (polling) | Adaptadores reais (ADR-005) |
| Testes funcionais em SQLite | Só a experiência de concorrência corre também em PostgreSQL | Correr a suite contra PostgreSQL no pipeline |
| Acessibilidade verificada só automaticamente | O Lighthouse cobre parte dos critérios WCAG | Teste manual com leitor de ecrã, teclado e zoom a 200 % |
| Autenticação com contas de teste | Sem registo nem gestão de contas; a associação familiar ↔ utente é feita por *seeders* | UC de gestão de contas |
| Revisão dos PRs #6–#19 sem registo | Integrados com o pipeline verde, mas antes de a proteção do `main` estar ativa e sem aprovação registada no GitHub; os PRs #8–#19 entraram de uma vez com o *merge* do #19 | Proteção do `main` ativa desde 13/12 (os PRs #20 e #21 já foram aprovados antes do *merge*); nas próximas iterações, rever e integrar cada PR antes de abrir o seguinte |
| SRS oficial | As alterações estão na cópia em Markdown (`docs/srs/E4b-SRS.md`, v2.2) | Atualizar o documento original |

## 5 Uso de IA na verificação

O agente (Claude Code, Claude Opus 5.5) gerou os testes Pest e Playwright a partir dos casos de teste da SRS, os cenários de dados, o pipeline e a experiência de concorrência. O grupo definiu as regras de negócio (BR-01 a BR-10, decisões do CR-01) e verifica os testes gerados com as perguntas da secção 2.3. Os valores dos casos de teste novos (CT-01.11, CT-01.12, CT-04.3, CT-05.4 a CT-07.1) foram propostos pelo agente e **aguardam confirmação do docente**. Os defeitos 1 e 2 da secção 3.2 foram encontrados pelos testes gerados e confirmados com testes de regressão que falham sem a correção.
