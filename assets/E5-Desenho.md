# E5: Desenho

| | |
|---|---|
| **Projeto** | MobiAssiste — Mobilidade assistida por voluntários para consultas |
| **Grupo** | Dinis Carvalho [125804], Hugo Lopes [119012], Inês Cardoso [125738], Guilherme Costa [125636] |
| **Data/versão** | 2026/12/09, v1.1 |
| **Sumário** | O MobiAssiste liga utentes com mobilidade reduzida a condutores voluntários e frotas adaptadas para deslocações a consultas não urgentes. Este documento define o plano técnico: uma aplicação web Laravel organizada como monólito modular, com áreas por perfil (Portal Web e App do Voluntário em PWA), uma API REST para a App do Voluntário e para a integração B2B com sistemas hospitalares, e adaptadores com simulador para os sistemas externos (Google Maps, sistema hospitalar, Táxi/TVDE, plataforma municipal). |

## Controlo de versões

| Data | Autor(es) | Descrição da alteração | Rastreabilidade (commits / OpenSpec) |
|---|---|---|---|
| 2026/11/18 | Grupo | v0.1 — primeira proposta: requisitos com impacto, vista lógica, ADR, integração B2B e API. | `b11ec0e` (OpenSpec init), `7b8d295` (`UC-01.S1`), `d37412f` (propostas nucleares), `ef93933` (E4-SRS) |
| 2026/11/18 | Grupo | v0.2 — 1.º incremento implementado: contrato da API e mapeamento slice → endpoint → módulo → teste atualizados. | `6af229e` — 12 changes arquivadas em `openspec/changes/archive/2026-11-18-*` e 4 specs em `openspec/specs/` |
| 2026/11/25 | Grupo | v0.3 — fecho da Iteração 4: alinhamento das rotas/perfis, frontend sem Alpine.js, simulador B2B, sincronização de estados, matching exclusivo e registo de utilização de IA. | Revisão final da Iteração 4 (`phpunit.xml`, `.env.testing`, `openspec/config.yaml`, `MatchingService`, `ADR-001/004/005`, `E5-Desenho.md`) |
| 2026/12/02 | Grupo | v0.4 — change requests CR-01 (hora de recolha), CR-02 (consultas recorrentes) e CR-03 (área do utente e do familiar): ADR-008, módulo Área do Utente, rotas `/utente` e mapeamento dos slices UC-01.S4, UC-01.S5, UC-15.S1 e UC-15.S2. | 4 changes arquivadas em `openspec/changes/archive/2026-12-02-*`; nova capability `area-utente` |
| 2026/12/09 | Grupo | v1.1 — Iteração 5: ADR-002 (estratégia de teste, Pest + Playwright, pipeline CI); 2.º incremento (FrotaParceiros, OperadoresRecurso, adaptador Táxi/TVDE com simulador); regras de seleção do matching (BR-10, issue MOBI-03); CR-01 com MODIFIED; mapeamento dos slices UC-05.S2, UC-05.S3, UC-06.S1, UC-06.S2, UC-07.S1. | Ramos/PR: `iter5-verificacao-playwright`, `docs-srs-cr01`, `cr-01-hora-recolha`, `uc-06-s1-disponibilidade-frota`, `uc-06-s2-bloqueio-conflitos`, `uc-05-s2-viatura-adaptada`, `uc-05-s3-uc-07-s1-operador-recurso`; `docs/cr/CR-01.md`; `docs/srs/E4b-SRS.md` |

---

## 1 Introdução

### 1.1 Sumário executivo

Este relatório apresenta as principais decisões relativamente ao plano técnico para a construção do sistema **MobiAssiste**.

O sistema terá uma única aplicação web, com áreas distintas por perfil de utilizador:

- **Portal Web** (`/portal`, desktop, *1.º incremento*), para o Técnico Social, o Operador da IPSS e o Gestor da IPSS: pedidos de transporte, canal assistido, perfis de mobilidade, histórico, cancelamentos e matching.
- **App do Voluntário** (`/voluntario`, PWA, mobile-first, instalável no telemóvel, *1.º incremento*), para o Condutor Voluntário: aceitação e execução das missões, notificações e Banco de Tempo.
- **API B2B** (`/api/v1/b2b/...`, sem interface gráfica, *1.º incremento*), para os sistemas hospitalares enviarem os eventos de entrada e fim de consulta.
- **Área do Utente e do Familiar** (`/utente`, mobile-first, *CR-03 / ADR-008*), para o utente com autonomia digital e para o familiar/cuidador associado pela IPSS: pedir transporte (incluindo consultas recorrentes), ver e cancelar pedidos e manter o perfil de mobilidade.
- **Áreas futuras (incrementos seguintes):** eventual separação de gestão (`/gestao`) e **Painel da Unidade de Saúde** (`/unidade`).

Os módulos de *frontend* integram com a lógica aplicacional de duas formas (ver ADR-003). As páginas do Portal Web são renderizadas no servidor e chamam diretamente a camada de aplicação. A App do Voluntário e os sistemas externos usam uma **interface de serviços (API REST)**, apresentada na secção 3.

### 1.2 Como é que utilizamos os recursos de AI

- **Agentes, modelo e processo:** Claude Code (Anthropic, modelo Claude Opus 5.5) na geração inicial dos artefactos e código dos slices da Iteração 4, e Antigravity na auditoria, validação e alinhamento final da Iteração 4. Na Iteração 5, o Claude Code gerou as changes do 2.º épico e do CR-01, a implementação, os testes Pest e Playwright (um por caso de teste, com os valores da SRS) e o pipeline; os valores dos casos de teste novos (CT-05.4 a CT-07.1) foram propostos pelo agente e confirmados pelo grupo, e cada pull request foi revisto por outro membro (ver ADR-002, "Verificação dos testes gerados pelo agente"). **OpenSpec** versão 1.13.0, seguindo o fluxo spec-driven (`proposal.md`, delta `spec.md`, `design.md`, `tasks.md` e arquivo após verificação dos testes).
- **Gerado com apoio do agente:** primeira versão deste documento (estrutura, tabelas e diagramas Mermaid), rascunhos dos ADR em `docs/adr/`, especificação dos 12 slices arquivados em `openspec/changes/archive/` e código/testes Pest dos respetivos módulos em `mobiassiste/`.
- **Escrito e decidido pelo grupo:** escolha da stack e das alternativas (ADR-001), divisão em módulos e fronteiras entre camadas (ADR-003 a ADR-007), regras de negócio (BR-01 a BR-06) e casos de teste da SRS (secção 3.6), definição dos dados de demonstração (`DemoSeeder`) e validação/correção dos `design.md` e da documentação de fecho da iteração.
- **Revisão e controlo de qualidade:** cada alteração produzida pelo agente foi revista por elementos do grupo e validada face aos casos de teste da SRS (valores concretos de DADO/QUANDO/ENTÃO, ex.: consulta nº 48213, voluntários a 3 km e a 12 km, duração 2h10 → crédito 2h15) e à conformidade estrita com `openspec validate --all --strict` e `php artisan test`. O que saiu do âmbito do slice foi revertido ou registado como futuro.

---

## 2 Arquitetura do sistema

### 2.1 Objetivos gerais

- **Acesso sem instalação, em desktop e telemóvel.** Técnicos sociais e gestores trabalham no portal, em computador. Os voluntários trabalham no telemóvel, em movimento e com rede móvel instável (ex.: interior dos hospitais). A SRS (4.3) exige portal web e aplicação móvel. A aplicação móvel é uma PWA da mesma aplicação web, o que mantém um só código e permite testar tudo com Playwright.
- **Integração com sistemas externos é central no produto.** O diferenciador B2B (Pilar 2) depende de receber eventos dos sistemas hospitalares por webhook. O matching depende de distâncias e rotas (Google Maps), o reencaminhamento depende de operadores Táxi/TVDE, e os vouchers dependem da plataforma municipal. Todos estes sistemas têm de ser **substituíveis e simuláveis** sem alterar a lógica de negócio.
- **Tempo quase real.** O voluntário deve ser avisado do fim da consulta em segundos (RNF-04, BR-05), para não ficar retido na sala de espera.
- **Dados sensíveis de saúde de pessoas idosas.** O RGPD obriga a encriptação, controlo de acessos por perfil e alojamento na UE (RNF-05).
- **Acessibilidade sénior.** A interface deve cumprir WCAG 2.1 AA, ter tipografia legível e permitir as operações principais em até 3 toques (RNF-03).
- **Requisito transversal deste projeto:** a aplicação web deve ser testável com Playwright, com seletores estáveis e dados de teste repostos antes de cada execução.

### 2.2 Requisitos com impacto na arquitetura

*Tabela 1: Resumo dos requisitos não funcionais com impacto na arquitetura.*

| Requisito | Descrição | Impacto na arquitetura |
|---|---|---|
| RNF-01 | O cálculo do matching termina em < 5 s para 100 % dos pedidos. | Módulo **Matching** isolado e sem chamadas externas no ciclo de cálculo: as distâncias vêm do adaptador de mapas, com cache. |
| RNF-02 | Carregamento de páginas e submissão de formulários em < 2 s. | Páginas renderizadas no servidor, validações síncronas simples (BR-01, BR-03) e índices na BD. Nada de chamadas externas no pedido HTTP de submissão. |
| RNF-03 | Ações do voluntário (aceitar, check-in, check-out) em ≤ 3 toques. | App do Voluntário como PWA mobile-first, com uma ação principal por ecrã e chamadas à API sem recarregar a página. |
| RNF-04 | Notificação de fim de consulta entregue na App do Voluntário em < 3 s. | Webhook B2B processado de forma síncrona e notificação persistida. A App lê as notificações por polling de 1 s, com evolução prevista para WebSockets (ADR-006). |
| RNF-05 | Dados pessoais e médicos encriptados em trânsito e em repouso, com controlo de acessos por perfil. | HTTPS (TLS 1.3) em toda a aplicação, campos sensíveis cifrados com AES-256, autorização por perfil em todas as rotas e alojamento na UE (ADR-007). |
| RNF-06 | Disponibilidade ≥ 99,5 % entre as 07:00 e as 20:00. | Monólito sem estado, executável em mais do que uma instância atrás de um *load balancer*, com BD gerida. Não entra no 1.º incremento. |
| RT-1 | A aplicação permite testes automáticos de ponta a ponta com Playwright: seletores estáveis e dados de teste repostos antes de cada execução. | Atributos `data-testid` nos elementos interativos, *seeders* com os dados dos casos de teste e BD reposta em cada teste. |

### 2.3 Vista geral da arquitetura

O sistema segue uma **arquitetura por camadas**, organizada como **monólito modular** (ADR-003). Cada módulo de domínio corresponde a uma área de comportamento da SRS e, no OpenSpec, a uma ou mais *capabilities*.

Legenda: os módulos a **negrito** com ★ entram no **1.º incremento** (épico #1). Os restantes ficam para incrementos seguintes.

```mermaid
flowchart TB
  EXT(["Sistemas externos<br/>(Hospital, Mapas, Táxi/TVDE, Município)"])

  subgraph UI["Apresentação"]
    direction LR
    PW["★ Portal Web"]
    AV["★ App do Voluntário"]
    AU["★ Área do Utente e Família"]
    PS["Painel Unidade de Saúde"]
  end

  subgraph API["Interface de serviços"]
    REST["★ API REST"]
  end

  subgraph DOM["Lógica do domínio"]
    direction LR
    subgraph NUC["Núcleo do transporte"]
      direction LR
      PED["★ Pedidos"] --> MAT["★ Matching"] --> MIS["★ Missões"] --> BT["★ Banco de Tempo"]
    end
    subgraph TRV["Transversais"]
      direction LR
      ID["★ Identidade e Acesso"]
      PERF["★ Perfis"]
      INT["★ Integração Saúde"]
      NOT["★ Notificações"]
    end
    subgraph INC2["2.º incremento"]
      direction LR
      FRO["★★ Frota de Parceiros"]
      REC["★★ Operadores de Recurso"]
    end
    subgraph FUT["Incrementos seguintes"]
      direction LR
      VOL["Credenciação"]
      MET["Métricas"]
    end
  end

  subgraph INF["Infraestrutura"]
    direction LR
    BD[("★ Persistência")]
    ADP["★ Adaptadores externos<br/>(simuláveis)"]
  end

  PW & AU & PS --> DOM
  AV --> REST
  REST --> DOM
  EXT -. "eventos B2B" .-> REST

  INT --> MIS
  MIS --> NOT
  MAT -- "distâncias" --> ADP
  BT -- "vouchers" --> ADP

  DOM --> BD
  ADP <-.-> EXT
```

A articulação entre os módulos decorre da seguinte forma:

| Módulo | Papel | UC | 1.º incr. |
|---|---|---|---|
| Identidade e Acesso | Autenticação e autorização por perfil (Utente, Técnico Social, Familiar, Gestor, Voluntário, Unidade de Saúde). Usado por todos os módulos. | transversal | ★ (login simples) |
| Área do Utente (UI) | Vistas mobile-first para o utente e o familiar/cuidador (`AreaUtenteController`); usa os serviços de Perfis e Pedidos e a regra de acesso BR-09. | UC-15 | ★ (CR-03) |
| Perfis | Utentes, grau de mobilidade e condicionantes, IPSS parceiras e associação familiar ↔ utente. Valida a elegibilidade social (BR-03) e o acesso por perfil (BR-09). | UC-02, UC-15 | ★ |
| Pedidos de Transporte | Submissão (BR-01: antecedência de 24 h; BR-07: hora de recolha; BR-08: séries recorrentes), histórico, estados e cancelamento do `PedidoTransporte`. | UC-01, 03, 04 | ★ |
| Matching | Escolhe o recurso pela BR-10 (exclusão, distância, desempate) — voluntário ou viatura adaptada (BR-02) —, reserva-o e cria a missão; sem recurso, aciona o UC-07 (BR-06). Usa o adaptador de mapas para as distâncias. | UC-05 | ★ (S1), ★★ (S2, S3) |
| Missões | Máquina de estados da missão (Atribuída → Aceite → Em Recolha → Em Consulta → Em Regresso → Concluída; ou Cancelada) e carimbos temporais. | UC-08, 12 | ★ (S1) |
| Banco de Tempo | Créditos por missão concluída, com arredondamento por excesso a blocos de 15 min (BR-04), saldo e vouchers. | UC-08, 09, 10 | ★ (crédito) |
| Integração Saúde (B2B) | Recebe e autentica (HMAC) os eventos hospitalares, correlaciona-os com a missão pelo nº da consulta e regista o tempo retido (BR-05). | UC-11 | ★ (S1) |
| Notificações | Cria e entrega notificações aos atores (persistidas, lidas pela App por polling ou Web Push). | transversal | ★ |
| Frota de Parceiros | Catálogo das viaturas adaptadas dos parceiros, períodos de disponibilidade, bloqueios para manutenção e conflitos de horário (`FrotaService::estaDisponivel`, usado pelo matching). | UC-06 | ★★ (2.º incr.) |
| Operadores de Recurso | Reencaminhamento para Táxi/TVDE quando não há recurso a menos de 2 h da recolha (BR-06), através do `TransporteRecursoGateway` (simulador). | UC-05 E1, UC-07 | ★★ (2.º incr.) |
| Credenciação de Voluntários | Validação de documentos e autorizações por tipo de missão. | UC-14 | — |
| Métricas e KPIs | Dashboard de tempos de espera e faltas para gestores e unidades de saúde. | UC-13 | — |

Regras de dependência:

- A UI e a API só chamam a camada de aplicação (serviços de cada módulo), nunca a BD diretamente.
- Os módulos de domínio comunicam através dos serviços públicos uns dos outros, nunca através das tabelas de outro módulo.
- Os sistemas externos só são acedidos através de **interfaces de adaptador** (ex.: `MapsGateway`). A implementação concreta (simulador ou real) é escolhida por configuração (ADR-005).

**Delimitação e exclusividade do Matching (UC-05.S1 a S3; regras na BR-10, issue MOBI-03):**

- **S1 (1.º incremento):** voluntários com veículo próprio para utentes com mobilidade ligeira ou moderada. **S2 (2.º incremento):** utentes com mobilidade severa só podem ter viatura adaptada — de parceiro, com disponibilidade no calendário do UC-06 e sem manutenção, ou de voluntário com `tipo_veiculo = adaptado`. **S3 (2.º incremento):** sem recurso elegível e a menos de 2 h da recolha, o pedido segue para o operador Táxi/TVDE (UC-07, BR-06); mobilidade severa nunca vai de táxi e gera um alerta ao gestor.
- **Seleção (BR-10), por esta ordem:** (1) **exclusão** — não autorizado, não disponível, incompatível com a mobilidade (BR-02, condição obrigatória e não peso), viatura sem disponibilidade ou em manutenção, ou com missão ativa cuja janela se sobreponha; (2) **ordenação** — distância ao ponto de recolha em km (2 casas decimais), calculada pelo `MapsGateway` (`SimuladorMaps`, Haversine, no projeto); (3) **desempate** — menos missões concluídas nos últimos 30 dias, voluntário antes de viatura, identificador mais baixo. Não há pesos numéricos.
- **Janela reservada por missão:** da hora de recolha até à hora da consulta + 2 h (`MissaoService::janela`; consulta e regresso estimados). Pedidos anteriores ao CR-01, sem hora de recolha, usam consulta − 45 min.
- **Dois pedidos para o mesmo recurso:** os pedidos são processados por ordem da hora da consulta; o primeiro reserva o recurso e, para o seguinte, esse recurso deixa de ser elegível (CT-05.5).
- **Exclusividade sob concorrência:** cada atribuição corre numa transação (`DB::transaction`) com `lockForUpdate()` sobre o pedido e os recursos candidatos, e só depois verifica as janelas ocupadas. **Em PostgreSQL** (produção, ADR-001) o `FOR UPDATE` faz uma segunda atribuição simultânea esperar e, ao continuar, ver o recurso ocupado. **Em SQLite** (desenvolvimento, testes e demonstração) o `FOR UPDATE` é ignorado; por isso a ligação usa `transaction_mode = IMMEDIATE` e `busy_timeout = 5000`, o que serializa as transações e produz o mesmo resultado. Evidência: `docs/qa/concorrencia-matching.md` (dois processos em simultâneo, 3 execuções por motor; também no pipeline).

**Sincronização de estados (`PedidoTransporte`, `Missao`, `ServicoRecurso` e eventos B2B):**

| Momento / Ação | `PedidoTransporte` | `Missao` / `ServicoRecurso` | Efeito / Módulo |
|---|---|---|---|
| Submissão com antecedência ≥ 24 h (BR-01) | `Pendente de Triagem` | — | `Pedidos`: hora de recolha **calculada** (consulta − 15 min − viagem pelo `MapsGateway`; só antecipável; BR-07, CR-01); numa consulta recorrente, um pedido por ocorrência, cada um com a sua recolha (BR-08); notifica autor. |
| Submissão com a morada sem localização (CR-01) | `Sob Validação da IPSS` (`motivo_validacao`) | — | `Pedidos`: hora de recolha indicada à mão; alerta aos gestores. |
| Submissão com antecedência < 24 h (BR-01) | `Sob Validação da IPSS` | — | `Pedidos`: alerta `validacao_urgente` aos gestores (não entra no matching automático). |
| Matching: voluntário elegível (UC-05.S1) | `Atribuído` | `Missao` `Atribuída` (`voluntario_id`) | `Matching` + `Missoes`: reserva a janela; notifica o voluntário. |
| Matching: viatura adaptada (UC-05.S2) | `Atribuído` | `Missao` `Atribuída` (`viatura_id`) | `Matching` + `FrotaParceiros`: reserva a viatura na janela; notifica os gestores (`viatura_reservada`). |
| Matching sem recurso, recolha < 2 h (UC-05.S3 → UC-07) | `Atribuído` | `ServicoRecurso` `aceite` (sem missão) | `OperadoresRecurso`: operador, motorista, referência e tarifa; notifica o autor e o utente (`pedido_reencaminhado`). |
| Matching sem recurso, recolha ≥ 2 h | `Pendente de Triagem` *(inalterado)* | — | Aguarda nova execução; mobilidade severa a < 2 h gera alerta `sem_recurso` aos gestores. |
| Aceitação e etapas na App (UC-08) | `Atribuído` | `Aceite` → `Em Recolha` → `Em Consulta` | `Missoes`: transições sequenciais via API (422 se fora de ordem), com carimbos temporais. |
| Webhook B2B `entrada_consulta` | *(inalterado)* | *(inalterado)* | `IntegracaoSaude`: HMAC, idempotência e auditoria em `eventos_b2b` (correlação completa no UC-12, épico #4). |
| Webhook B2B `fim_consulta` (UC-11) | *(inalterado)* | `Em Consulta` *(exigido)* | Regista `fim_consulta_em` e `alerta_regresso_em` (BR-05) e notifica o voluntário com a rota. **Reenvio do mesmo `id_evento`:** 202 sem nova notificação nem novos carimbos. Missão noutro estado: 404, sem efeitos. |
| Check-in de regresso (UC-08) | `Atribuído` | `Em Regresso` | `Missoes`: regista `regresso_em`. |
| Conclusão da missão (UC-08) | `Concluído` | `Concluída` | Na mesma transação, conclui o pedido e credita o tempo (`recolha_em` → `concluida_em`, múltiplos de 15 min, BR-04); um movimento por missão (`missao_id` único), por isso uma repetição não credita duas vezes. |
| Cancelamento do pedido (UC-04) | `Cancelado` | `Missao` `Cancelada` / `ServicoRecurso` `cancelado` | Liberta o recurso; notifica o voluntário ou, se for viatura, os gestores. A menos de 2 h **da hora de recolha** (BR-07, CR-01): `cancelamento_tardio` e alerta aos gestores. |

### 2.4 Integração de sistemas e dispositivos

| Sistema externo | Direção | Protocolo | 1.º incremento |
|---|---|---|---|
| Sistema Hospitalar (API B2B) | Entrada: o hospital chama o MobiAssiste | Webhook HTTPS/JSON, assinado com HMAC-SHA256 | **Simulador**: comando `php artisan simular:fim-consulta {nº}` |
| Google Maps (distâncias, rotas) | Saída | REST (Distance Matrix, Directions) | **Simulador**: distância em linha reta (Haversine) a partir das coordenadas guardadas; rota = link de navegação |
| Táxi/TVDE | Saída | REST | **Simulador** `SimuladorTransporteRecurso` (aceita à tarifa convencionada; 2.º incremento) |
| Plataforma Municipal de Recompensas | Saída | REST | — |
| Notificações push | Saída | Web Push (VAPID) | Polling da App (ADR-006) |

**Diagrama de sequência — UC-11.S1: alerta B2B de fim de consulta (CT-11.1, CT-11.2)**

```mermaid
sequenceDiagram
  autonumber
  participant H as Sistema Hospitalar<br/>(simulador)
  participant API as API REST<br/>/api/v1/b2b
  participant INT as Integração Saúde
  participant MIS as Missões
  participant NOT as Notificações
  participant BD as BD
  participant APP as App do Voluntário (PWA)

  H->>API: POST /api/v1/b2b/hospital/eventos<br/>Headers: X-Unidade-Id, X-Assinatura (HMAC-SHA256)<br/>{tipo:"fim_consulta", numero_consulta:"48213", ocorrido_em}
  API->>INT: receberEvento(payload, cabeçalhos)
  INT->>INT: validar assinatura HMAC com o segredo da unidade
  alt assinatura inválida
    INT-->>API: erro de autenticação
    API-->>H: 401 Unauthorized
  else assinatura válida
    INT->>BD: guardar EventoB2B (idempotente por id do evento)
    INT->>MIS: missaoPorConsulta("48213")
    MIS-->>INT: Missão (estado "Em Consulta", voluntário)
    INT->>MIS: registarFimConsulta(missão, ocorrido_em)
    MIS->>BD: carimbos temporais (fim consulta, alerta enviado)
    MIS->>NOT: notificar(voluntário, "Fim de consulta", rota de regresso)
    NOT->>BD: guardar Notificação
    API-->>H: 202 Accepted {missao_id}
  end
  loop polling a cada 1 s (ADR-006)
    APP->>API: GET /api/v1/notificacoes?desde=…
    API-->>APP: [Notificação "Fim de consulta", link da rota]
  end
  Note over H,APP: RNF-04: do envio do evento até a notificação aparecer na App, < 3 s
```

Protocolo do webhook (especificação para o programador):

- **Autenticação:** cada unidade de saúde tem um `X-Unidade-Id` e um segredo partilhado. `X-Assinatura = hex(HMAC-SHA256(segredo, corpo do pedido))`. Pedidos com assinatura inválida recebem `401` e não são processados.
- **Idempotência:** o `id_evento` do hospital é único. Um reenvio do mesmo evento devolve `202` sem repetir a notificação.
- **Dados mínimos (RGPD):** o hospital envia apenas o nº da consulta e o tipo de evento, nunca dados clínicos.
- **Respostas:** `202` evento aceite; `401` assinatura inválida; `404` nenhuma missão ativa para a consulta; `422` payload inválido.

### 2.5 Decisões de arquitetura (ADR)

Cada ADR tem um ficheiro em `docs/adr/`, referido no contexto do OpenSpec. Uma decisão que contrarie um ADR existente exige um ADR novo.

*Tabela 2: Decisões de arquitetura.*

| ADR | Decisão | Alternativas consideradas | Consequências |
|---|---|---|---|
| [ADR-001](../docs/adr/ADR-001-stack.md) | Backend **PHP ≥ 8.3 + Laravel 13**. Frontend **Blade + Tailwind CSS + JavaScript nativo** (PWA na App do Voluntário). Base de dados **PostgreSQL** (SQLite em testes e desenvolvimento local). Testes do 1.º incremento com **Pest 5** (testes de funcionalidade e de API). | Node/TypeScript (Express + React): duas *codebases* e mais configuração. Python (FastAPI + React): o grupo tem menos experiência. Java (Spring Boot): esqueleto mais pesado para o prazo. PHP sem *framework*: sem ORM, *migrations* nem testes prontos. | Rotas, ORM, *migrations*, validação, encriptação e testes já incluídos. Um teste por *scenario*, com o nome iniciado pelo ID do CT. HTML no servidor com `data-testid`, pronto para Playwright na Iteração 5. Menos adequado a uma futura app nativa (mitigado pela API REST). |
| [ADR-002](../docs/adr/ADR-002-estrategia-teste.md) | **Estratégia de teste**: Pest (regras e fronteiras, no servidor), Playwright à API (`e2e/api`) e de ponta a ponta (`e2e/`, Portal em *desktop* e App/área do utente em telemóvel); título de cada teste começa pelo ID do CT; dados repostos por cenário (`/_e2e/cenario`, só em `APP_ENV=e2e`). **Pipeline** GitHub Actions em cada PR e no `main`: `openspec validate --strict`, compilação, Pest e Playwright. | Só Pest (não exercita o navegador); só Playwright pela interface (lento e frágil nos valores de fronteira). | Rastreabilidade CT → scenario → teste → pipeline; a aplicação arranca no próprio *job* (SQLite e simuladores); suite de ponta a ponta sequencial (~1 min). |
| [ADR-003](../docs/adr/ADR-003-monolito-modular-api.md) | **Monólito modular** em camadas. O Portal Web é renderizado no servidor e chama a camada de aplicação. A **API REST /api/v1** serve a App do Voluntário e os sistemas externos. | Microserviços: custo operacional desproporcionado para 4 pessoas e 1 semestre. SPA + API para tudo: duplica validações e atrasa o 1.º incremento. | Um só *deploy* e uma só BD. Fronteiras entre módulos mantidas por convenção (pastas e serviços). A API é o contrato estável para a App e para os parceiros B2B. |
| [ADR-004](../docs/adr/ADR-004-canais-pwa.md) | **Uma aplicação web com áreas por perfil**. A "app móvel" do voluntário é uma **PWA** responsiva, sem app nativa no 1.º incremento. | App nativa (Flutter/React Native): não testável com Playwright e obriga a uma segunda *codebase*. Apps web separadas por ator: duplicam autenticação e componentes. | Toda a UI é testável com Playwright (*viewport* móvel para a App). A PWA é instalável no ecrã inicial. Push em iOS limitado, mitigado por polling (ADR-006). |
| [ADR-005](../docs/adr/ADR-005-adaptadores-simuladores.md) | Sistemas externos atrás de **interfaces de adaptador**, com **simulador** por omissão em desenvolvimento e testes. | Chamar as APIs reais diretamente: testes lentos, pagos e não determinísticos. | Testes determinísticos com os valores dos CT (ex.: 3 km e 12 km no CT-05.1). Trocar de fornecedor não altera o domínio. |
| [ADR-006](../docs/adr/ADR-006-notificacoes-tempo-real.md) | Notificações **persistidas na BD**. A App do Voluntário faz **polling de 1 s** no 1.º incremento, com evolução para WebSockets (Laravel Reverb) e Web Push. | WebSockets desde o início: mais um servidor para gerir. Push nativo: exige app nativa. | Cumpre o RNF-04 (< 3 s) de forma simples e testável. Mais pedidos ao servidor (aceitável à escala de uma IPSS). |
| [ADR-008](../docs/adr/ADR-008-area-utente-familiar.md) | **Área `/utente`** mobile-first para o utente e o familiar/cuidador (CR-03), com acesso pela BR-09 centralizado em `PerfilUtenteService::podeVer` e reutilização dos serviços do Portal. Antecipa parte do ADR-004. | Dar-lhes acesso ao Portal (pouco adequado a seniores); app separada (segunda *codebase*). | Utentes e familiares tratam dos transportes sem a IPSS; mais uma área a manter acessível; contas criadas pela IPSS (sem auto-registo). |
| [ADR-007](../docs/adr/ADR-007-protecao-dados.md) | **TLS 1.3** em toda a aplicação, **campos sensíveis cifrados (AES-256)** com os *casts* `encrypted` do Laravel, autorização por perfil (*Policies*) e alojamento em região UE. | Encriptação total da BD apenas ao nível do disco: não protege contra acessos indevidos na aplicação. | Cumpre o RNF-05. Campos cifrados não são pesquisáveis por SQL: só se cifram dados de saúde e contactos, nunca chaves de pesquisa. |

### 2.6 Alinhamento com processo (OpenSpec)

O desenho chega ao agente através do `openspec/config.yaml`. Excerto a acrescentar ao `context` e às `rules`, mantendo as linhas da Iteração 3:

```yaml
context: |
  # (linhas da Iteração 3: idioma, projeto, atores, conceitos, restrições)
  Arquitetura: docs/design/E5-Desenho.md. Monólito modular Laravel em camadas (UI → API/Controllers → Serviços de domínio → Infraestrutura).
  Módulos: IdentidadeAcesso, Perfis, Pedidos, Matching, Missoes, BancoTempo, IntegracaoSaude, Notificacoes, AreaUtente (1.º incremento); FrotaParceiros, OperadoresRecurso (2.º incremento); Credenciacao, Metricas (futuro).
  Decisões: docs/adr/ (ADR-001 stack: Laravel 13 + Blade/Tailwind + JS nativo + PostgreSQL, testes com Pest).
  Contrato da API: secção 3.1 do E5 (e docs/api/openapi.yaml, se existir). Não criar endpoints fora do contrato.
  Integrações (Google Maps, Sistema Hospitalar, Táxi/TVDE, Plataforma Municipal) através de adaptadores, com simulador.
rules:
  design:
    - Indicar os módulos (E5 2.3) e, se houver API, os endpoints afetados.
    - Referir os ADR aplicáveis; um desvio à arquitetura exige um ADR novo.
  tasks:
    - Uma tarefa de teste por scenario.
    - O nome de cada teste de scenario começa pelo ID do caso de teste (CT-nn.k); testes adicionais usam prefixo explícito.
    - Os testes do slice passam antes do arquivo.
```

**O que fica no E5 e o que fica na change.** O E5 regista as decisões que valem para todo o sistema: stack, módulos e dependências, protocolo de integração, contrato da API e ADR. O `design.md` de cada change regista apenas o que é específico do slice: os módulos e endpoints que toca, os ADR que aplica e as decisões locais (ex.: fórmula de pontuação do matching, máquina de estados da missão). As *specs* continuam a descrever só comportamento observável, com origem nos casos de teste e nas regras da SRS. Módulos, endpoints e tecnologia podem mudar sem alterar esse comportamento, e por isso pertencem ao desenho.

---

## 3 Interface de serviços

A interface de serviços é uma **API REST JSON versionada (`/api/v1`)** e tem três consumidores:

1. a **App do Voluntário** (PWA), autenticada com um token Laravel Sanctum criado no login do voluntário;
2. o **Gestor da IPSS** (ou um agendador), para acionar o matching;
3. os **sistemas hospitalares** (B2B), autenticados por assinatura HMAC por unidade de saúde.

O Portal Web não usa a API: as suas rotas web (`/portal/...`) chamam os mesmos serviços de aplicação (ADR-003). Os endpoints de pedidos e perfis ficam no contrato como **futuros**, para clientes que venham a precisar deles (app nativa, parceiros); não estão implementados no 1.º incremento.

### 3.1 API de serviços

*Tabela 3: Contrato da API de serviços de acesso ao backend.*

| Coleção (recurso) | Ponto de acesso (método + URI) | Funcionalidade / mensagem | 1.º incr. |
|---|---|---|---|
| b2b | `POST /api/v1/b2b/hospital/eventos` | Webhook hospitalar `{id_evento, tipo: fim_consulta \| entrada_consulta, numero_consulta, ocorrido_em}`, cabeçalhos `X-Unidade-Id` e `X-Assinatura` (HMAC-SHA256). Respostas 202/401/404/422 | ★ |
| missoes | `GET /api/v1/missoes?voluntario=me` | Missões ativas do voluntário autenticado | ★ |
| missoes | `POST /api/v1/missoes/{id}/aceitacao` | Aceitar a missão (Atribuída → Aceite) | ★ |
| missoes | `POST /api/v1/missoes/{id}/checkins` | Registar uma etapa: `{etapa: "recolha" \| "chegada" \| "regresso"}`; fora de ordem → 422 | ★ |
| missoes | `POST /api/v1/missoes/{id}/conclusao` | Encerrar a missão, concluir o pedido e creditar o Banco de Tempo (BR-04) | ★ |
| notificacoes | `GET /api/v1/notificacoes?desde={timestamp}` | Notificações novas do utilizador autenticado (polling, ADR-006) | ★ |
| matching | `POST /api/v1/matching/execucoes` | Acionar o motor de matching (Gestor da IPSS); devolve, por pedido, `atribuido`, `recurso`, `tipo_recurso` (`voluntario` \| `viatura` \| `operador`), `distancia_km`, `duracao_ms` e `motivo` | ★ |
| pedidos | `POST /api/v1/pedidos` | Submeter pedido de transporte | futuro |
| pedidos | `GET /api/v1/pedidos?utente={id}&estado={estado}` | Listar e filtrar os pedidos de um utente | futuro |
| pedidos | `GET /api/v1/pedidos/{id}` | Detalhe de um pedido | futuro |
| pedidos | `POST /api/v1/pedidos/{id}/cancelamento` | Cancelar um pedido, com motivo | futuro |
| utentes | `GET /api/v1/utentes/{id}` · `PUT /api/v1/utentes/{id}/perfil-mobilidade` | Consultar / atualizar o perfil de mobilidade | futuro |
| banco-tempo | `GET /api/v1/banco-tempo/saldo` | Saldo e extrato do voluntário (UC-09) | futuro |

### 3.2 Mapeamento dos slices para a API e os módulos

*Tabela 4: Mapeamento slice → endpoint/rota → módulo (épico #1, todos implementados e arquivados).*

| Slice | Casos de teste | Endpoint(s) API / rota web | Módulo(s) | Testes |
|---|---|---|---|---|
| UC-01.S1 | CT-01.1, CT-01.2 | `GET /portal/pedidos/novo`, `POST /portal/pedidos/resumo`, `POST /portal/pedidos`, `GET /portal/pedidos/{id}` | Pedidos; Perfis; IntegracaoSaude; Notificacoes | `tests/Feature/UC01/SolicitarTransporteTest.php` |
| UC-01.S2 | CT-01.3 | `POST /portal/pedidos` (perfil operador_ipss → canal assistido) | Pedidos; IdentidadeAcesso | `tests/Feature/UC01/CanalAssistidoTest.php` |
| UC-01.S3 | CT-01.4, CT-01.5 | `POST /portal/pedidos/resumo`, `POST /portal/pedidos` | Pedidos; Notificacoes | `tests/Feature/UC01/AntecedenciaMinimaTest.php` |
| UC-02.S1 | CT-02.1 | `GET /portal/utentes/{id}`, `PUT /portal/utentes/{id}/perfil` | Perfis | `tests/Feature/UC02/GerirPerfilTest.php` |
| UC-02.S2 | CT-02.2, CT-02.3 | `GET /portal/utentes/{id}/perfil/editar`, `PUT /portal/utentes/{id}/perfil` | Perfis | `tests/Feature/UC02/CancelarValidarPerfilTest.php` |
| UC-03.S1 | CT-03.1 | `GET /portal/utentes/{id}/pedidos`, `GET /portal/pedidos/{id}` | Pedidos; Missoes | `tests/Feature/UC03/ConsultarHistoricoTest.php` |
| UC-03.S2 | CT-03.2, CT-03.3 | `GET /portal/utentes/{id}/pedidos?estado=` | Pedidos | `tests/Feature/UC03/FiltrarHistoricoTest.php` |
| UC-04.S1 | CT-04.1 | `POST /portal/pedidos/{id}/cancelamento` | Pedidos; Missoes; Notificacoes | `tests/Feature/UC04/CancelarPedidoTest.php` |
| UC-04.S2 | CT-04.2 | `POST /portal/pedidos/{id}/cancelamento` | Pedidos; Missoes; Notificacoes | `tests/Feature/UC04/CancelamentoTardioTest.php` |
| UC-05.S1 | CT-05.1, CT-05.2, CT-05.3 | `POST /portal/matching`; `POST /api/v1/matching/execucoes` | Matching; Pedidos; Missoes; Notificacoes; Infraestrutura/Mapas | `tests/Feature/UC05/MatchingTest.php` |
| UC-08.S1 | CT-08.1, CT-08.2 | `GET /voluntario`; `POST /api/v1/missoes/{id}/aceitacao`, `/checkins`, `/conclusao`; `GET /api/v1/notificacoes` | Missoes; BancoTempo; Notificacoes | `tests/Feature/UC08/RealizarMissaoTest.php` |
| UC-11.S1 | CT-11.1, CT-11.2 | `POST /api/v1/b2b/hospital/eventos`; `GET /api/v1/notificacoes` | IntegracaoSaude; Missoes; Notificacoes; Infraestrutura/Mapas | `tests/Feature/UC11/AlertaFimConsultaTest.php` |
| UC-01.S4 (CR-01) | CT-01.6, CT-01.7 | `POST /portal/pedidos/resumo`, `POST /portal/pedidos` (e equivalentes em `/utente`) | Pedidos; Missoes (App mostra a recolha) | `tests/Feature/UC01/HoraRecolhaTest.php` |
| UC-01.S5 (CR-02) | CT-01.8, CT-01.9, CT-01.10 | `POST /portal/pedidos/resumo`, `POST /portal/pedidos` (e equivalentes em `/utente`) | Pedidos; Notificacoes | `tests/Feature/UC01/PedidoRecorrenteTest.php` |
| UC-15.S1 (CR-03) | CT-15.1, CT-15.2, CT-15.3 | `GET /utente`, `GET /utente/u/{id}`, `…/pedidos/novo`, `POST …/pedidos/resumo`, `POST …/pedidos`, `GET …/pedidos/{p}`, `POST …/pedidos/{p}/cancelamento`, `GET`/`PUT …/perfil` | Área do Utente; Perfis; Pedidos | `tests/Feature/UC15/AreaFamiliarTest.php` |
| UC-15.S2 (CR-03) | CT-15.4, CT-15.5 | as mesmas rotas `/utente` (o utente é encaminhado para a sua página) | Área do Utente; Perfis; Pedidos | `tests/Feature/UC15/AreaUtenteTest.php` |
| CR-01 (UC-01.S4, UC-01.S5, UC-04) | CT-01.1, CT-01.6–CT-01.8, CT-01.11, CT-01.12, CT-04.2, CT-04.3 | `POST /portal/pedidos/resumo`, `POST /portal/pedidos`, `POST /portal/pedidos/{id}/cancelamento` (`ambito`) e equivalentes em `/utente` | Pedidos; Missoes; Infraestrutura/Mapas | `tests/Feature/UC01/HoraRecolhaTest.php`, `tests/Feature/UC04/CancelarSerieTest.php`, `e2e/cr01.spec.ts` |
| UC-05.S2 (2.º incr.) | CT-05.4, CT-05.5; CT-05.6, CT-05.7 (BR-10) | `POST /portal/matching`; `POST /api/v1/matching/execucoes` | Matching; Missoes; FrotaParceiros; Notificacoes | `tests/Feature/UC05/ViaturaAdaptadaTest.php`, `e2e/uc05.spec.ts`, `e2e/api/uc05.api.spec.ts` |
| UC-05.S3 + UC-07.S1 (2.º incr.) | CT-05.8, CT-05.9, CT-07.1 | `POST /portal/matching`; `POST /api/v1/matching/execucoes`; `GET /portal/pedidos/{id}` | Matching; OperadoresRecurso; Infraestrutura/TransporteRecurso; Pedidos | `tests/Feature/UC07/OperadorRecursoTest.php`, `e2e/uc07.spec.ts` |
| UC-06.S1 (2.º incr.) | CT-06.1 | `GET /portal/frota`, `POST /portal/frota/{viatura}/disponibilidades` | FrotaParceiros | `tests/Feature/UC06/DisponibilidadeFrotaTest.php`, `e2e/uc06.spec.ts` |
| UC-06.S2 (2.º incr.) | CT-06.2, CT-06.3 | `POST /portal/frota/{viatura}/bloqueios`, `GET /portal/frota?verificar_data=&verificar_hora=` | FrotaParceiros | `tests/Feature/UC06/BloqueioConflitosTest.php`, `e2e/uc06.spec.ts` |

Rastreabilidade: caso de teste (SRS 3.6) → *scenario* com o mesmo ID em `openspec/specs/<capability>/spec.md` → teste Pest e teste Playwright com o nome iniciado pelo ID (`npx playwright test --grep "CT-05"`) → resultado no pipeline (`.github/workflows/ci.yml`) → código no módulo indicado (`mobiassiste/app/Modules/<Modulo>`). As changes arquivadas estão em `openspec/changes/archive/`.
