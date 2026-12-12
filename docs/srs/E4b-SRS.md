# E4b — Especificação de Requisitos de Software (SRS)

**Projeto:** MobiAssiste — Mobilidade assistida por voluntários para consultas
**Grupo:** Dinis Carvalho [125804], Hugo Lopes [119012], Inês Cardoso [125738], Guilherme Costa [125636]
**Versão:** 2.2 (2026-12-09) — cópia em Markdown da E4b-SRS (`assets/E4-SRS/E4_SRS.pdf`), usada pelo agente (OpenSpec), atualizada na Iteração 5.

| Versão | Data | Alteração |
|---|---|---|
| 2.0 | 2026-11 | E4b-SRS (PDF): slices e casos de teste do 1.º épico. |
| 2.2 | 2026-12-09 | **CR-01 completo** (SCRUM-43): hora de recolha calculada automaticamente (BR-07 alterada), consultas recorrentes passam a fazer parte do CR-01 (BR-08), cancelamento de uma série (UC-04 A1); CT-01.1, CT-01.6, CT-01.7, CT-01.8 alterados; CT-01.11, CT-01.12, CT-04.3 novos. |
| 2.1 | 2026-12-09 | Cópia em Markdown. **CR-01** (hora de recolha; ver `docs/cr/CR-01.md`): BR-07, UC-01, CT-01.1, CT-01.6, CT-01.7, CT-04.2. Melhorias aprovadas pelo grupo e integradas (2026-12-02): consultas recorrentes (BR-08, CT-01.8 a CT-01.10) e área do utente/familiar (UC-15, BR-09, CT-15.1 a CT-15.5). **2.º épico:** UC-05.S2, UC-05.S3, UC-06.S1, UC-06.S2, UC-07.S1 (BR-06 clarificada, BR-10 nova, CT-05.4 a CT-05.9, CT-06.1 a CT-06.3, CT-07.1), em resposta ao feedback MOBI-03. |

> Os requisitos e casos de teste alterados pelo CR-01 estão marcados com **[CR-01]**. Os valores dos casos de teste novos (CT-05.4 a CT-07.1) foram propostos pelo agente e **têm de ser confirmados pelo grupo**.

---

## 1 Introdução

### 1.1 Sumário executivo

O MobiAssiste é uma plataforma digital que liga pessoas idosas e cidadãos com mobilidade reduzida a condutores voluntários e a frotas adaptadas parceiras, garantindo acompanhamento personalizado em deslocações a consultas, exames e tratamentos médicos não urgentes, com o objetivo de reduzir o absentismo hospitalar e promover a inclusão e a autonomia.

O sistema **inclui**:

a) **Agendamento assistido** de transporte e acompanhamento "porta-a-porta" e "gabinete-a-gabinete", acessível a utentes, familiares e técnicos de instituições sociais (IPSS e lares);
b) **Triagem e matching inteligente** entre o grau de mobilidade do utente (ligeira, moderada ou severa) e a viatura/condutor mais adequado;
c) **Integração hospitalar e notificação em tempo real** do voluntário por integração B2B com os sistemas hospitalares;
d) **Gamificação e retenção do voluntariado** com um Banco de Tempo e benefícios não monetários.

O sistema **exclui**: e) serviços de emergência médica (INEM/112); f) gestão financeira e mecânica dos veículos privados dos voluntários.

### 1.2 Como fizemos o levantamento de requisitos

- **Análise documental e regulamentar:** Lei do Voluntariado e modelos de financiamento do Transporte Não Urgente de Doentes (TNUD) do SNS.
- **Mapeamento de perfis de stakeholders e ineficiências:** necessidades e condicionantes de idosos com mobilidade ligeira, moderada ou severa, técnicos sociais de lares e condutores voluntários.
- **Análise concorrencial:** ambulâncias, táxis e TVDE, para identificar lacunas de acompanhamento e oportunidades (integração B2B hospitalar, Banco de Tempo).

### 1.3 Stakeholders e envolvimento

| Stakeholder | Interesse / necessidades |
|---|---|
| IPSS Promotora & Rede Municipal | Coordenação operacional eficiente, gestão de voluntários, relatórios de impacto social e otimização dos recursos comunitários. |
| Utentes / Seniores Vulneráveis | Transporte pontual, seguro e acompanhamento humanizado "porta-a-porta", sem dependência de processos digitais complexos. |
| Técnicos Sociais (Lares / ERPIs) | Agendamento múltiplo de transportes para residentes, acompanhamento do estado dos pedidos e apoio adaptado. |
| Familiares e Cuidadores | Tranquilidade, facilidade de agendamento em nome do idoso e notificações sobre a deslocação. |
| Condutores Voluntários | Flexibilidade na aceitação de missões, clareza nas rotas/tarefas e transparência no Banco de Tempo. |
| Unidades de Saúde / ULS (clientes B2B) | Redução do absentismo, salas de espera mais livres e integração direta de alertas via API. |
| Municípios e Parceiros Sociais | Maximização do uso de frotas adaptadas em períodos de subaproveitamento e benefícios comunitários locais. |

## 2 Descrição geral

**Perspetiva do produto.** Plataforma multicanal (aplicação móvel, portal web e canal telefónico assistido) para a gestão de mobilidade assistida em deslocações a consultas e exames não urgentes. Substitui o agendamento manual (telefone, papel, coordenação informal). Depende de integrações com: (1) sistemas de gestão de consultas das unidades de saúde (API B2B); (2) frotas de parceiros (municípios, bombeiros, IPSS) e operadores de transporte profissional (táxi/TVDE) usados como recurso; (3) parceiros de benefícios; (4) serviços de localização e navegação.

**Ambiente operacional.** Três canais: (i) aplicação móvel; (ii) portal web para técnicos sociais, familiares e coordenadores; (iii) canal telefónico assistido. Alojamento em *cloud* na UE (RGPD). Piloto previsto: 300 utentes, 60 voluntários, **4 viaturas adaptadas de parceiros**, 2 unidades de saúde, cerca de 20 missões por dia útil (13 por voluntários, 6 por viaturas adaptadas e 1 por operador de recurso).

## 3 Casos de utilização e atores

### 3.1 Identificação dos atores

| Ator | Tipo | Descrição |
|---|---|---|
| Utente | Primário | Pessoa idosa ou com mobilidade reduzida; interage sobretudo por canal assistido ou familiar; com autonomia digital, usa a área do utente (UC-15). |
| Técnico Social | Primário | Profissional de um lar/centro de dia que submete e acompanha pedidos no portal. |
| Familiar / Cuidador | Primário | Pessoa próxima que agenda e acompanha pedidos em nome do utente (UC-15). |
| Gestor da IPSS | Primário | Coordena a operação: aprova alocações, gere a frota de parceiros, acompanha viagens e indicadores. |
| Condutor Voluntário | Primário | Aceita e realiza missões com veículo próprio ou viatura adaptada; gere o Banco de Tempo. |
| Responsável da Unidade de Saúde | Primário | Representante do hospital/centro de saúde (cliente B2B) que consulta relatórios. |
| Sistema Hospitalar | Primário | Sistema de gestão de consultas que notifica a entrada e o fim de consulta (API B2B). |
| Operador de Transporte Profissional (Táxi/TVDE) | Suporte | Operador externo com tarifa convencionada, usado quando não há voluntário nem viatura adaptada (UC-07). |
| Parceiro de Benefícios | Suporte | Entidade que disponibiliza e valida os benefícios do Banco de Tempo. |
| Serviço de Mapas e Navegação | Suporte | Localização, distâncias e rotas (no projeto, através de um simulador — ADR-005). |

### 3.2 Casos de utilização

| UC | Ator primário | Objetivo / valor | Prioridade |
|---|---|---|---|
| UC-01 Solicitar Transporte Assistido (Nuclear) | Utente / Técnico Social / Familiar | Agendar transporte acompanhado com apoio adaptado | Alta |
| UC-02 Gerir Perfil do Utente e Mobilidade | Utente / Técnico Social / Familiar | Parametrizar restrições físicas e de saúde para o matching | Alta |
| UC-03 Consultar Histórico e Estado de Pedidos | Utente / Técnico Social / Familiar | Acompanhar pedidos e o histórico de viagens | Baixa |
| UC-04 Cancelar Pedido de Transporte | Utente / Técnico Social / Familiar | Anular uma viagem e libertar os recursos | Alta |
| UC-05 Calcular e Atribuir Frota/Voluntário (Nuclear) | Gestor da IPSS | Corresponder o pedido ao condutor ou viatura adaptada mais adequada | Alta |
| UC-06 Gerir Disponibilidade da Frota de Parceiros | Gestor da IPSS | Manter o calendário das viaturas adaptadas dos parceiros | Alta |
| UC-07 Reencaminhar Pedido para Operador de Recurso | Sistema | Alocar um serviço Táxi/TVDE quando a rede principal não responde | Média |
| UC-08 Realizar Missão de Transporte (Nuclear) | Condutor Voluntário | Aceitação, recolha, acompanhamento e encerramento da viagem | Alta |
| UC-09 Consultar Saldo e Extrato do Banco de Tempo | Condutor Voluntário | Ver horas acumuladas | Média |
| UC-10 Resgatar Benefício / Voucher Comunitário | Condutor Voluntário | Converter créditos em recompensas | Média |
| UC-11 Receber Alerta B2B de Fim de Consulta (Nuclear) | Sistema Hospitalar | Notificar o fim da consulta e desencadear o regresso | Alta |
| UC-12 Registar Entrada/Saída na Unidade de Saúde | Condutor Voluntário | Check-in/check-out na unidade | Média |
| UC-13 Consultar Dashboard de Métricas e Tempos de Espera | Gestor da IPSS / Hospital | Indicadores de operação | Média |
| UC-14 Validar Identidade e Credenciais do Voluntário | Condutor Voluntário | Ficar autorizado a receber missões | Alta |
| UC-15 Aceder à Área do Utente e do Familiar | Utente / Familiar | Tratar dos transportes sem depender do técnico | Alta |

### 3.3 Roadmap indicativo para o desenvolvimento

| Épico | UC | Slices | Incremento |
|---|---|---|---|
| #1 Gestão de Perfis e Triagem Assistida | UC-01, UC-02, UC-03, UC-04, UC-15; nucleares UC-05, UC-08, UC-11 | UC-01.S1–S5, UC-02.S1–S2, UC-03.S1–S2, UC-04.S1–S2, UC-15.S1–S2, UC-05.S1, UC-08.S1, UC-11.S1 | 1.º (v0.1) + CR-01 e melhorias |
| #2 Engine de Matching e Frota Híbrida | UC-05, UC-06, UC-07 | **UC-05.S2, UC-05.S3, UC-06.S1, UC-06.S2, UC-07.S1** (selecionados); UC-07.S2 adiado | 2.º (v0.2) |
| #3 App do Voluntário, Banco de Tempo e Recompensas | UC-08, UC-09, UC-10, UC-14 | UC-08.S2–S3, UC-09.S1–S2, UC-10.S1–S2, UC-14.S1–S4 | Futuro |
| #4 Módulo B2B de Integração de Saúde & Telemática | UC-11, UC-12, UC-13 | UC-11.S2–S3, UC-12.S1–S2, UC-13.S1 | Futuro |

### 3.4 Especificação das interações

#### 3.4.1 UC-01 Solicitar Transporte Assistido (Nuclear)

| | |
|---|---|
| **Ator primário** | Utente / Técnico Social / Familiar ou Cuidador |
| **Objetivo** | Agendar transporte acompanhado "porta-a-porta" para consulta ou exame, indicando as necessidades de mobilidade. |
| **Pré-condições** | O ator está autenticado e o perfil do utente está registado. |
| **Pós-condições** | O pedido fica "Pendente de Triagem" e disponível para o matching. |
| **Fluxo básico** | 1. O ator seleciona "Solicitar Transporte". 2. O sistema apresenta o formulário. 3. O ator insere a data, hora, unidade de saúde e nº da consulta, confirma o ponto de recolha (por omissão, a morada do utente) e as condicionantes, e indica se a consulta é recorrente. **O sistema calcula a hora de recolha; o ator pode antecipá-la [CR-01].** 4. O sistema valida as restrições (BR-01, BR-03, **BR-07 [CR-01]**) e apresenta o resumo. 5. O ator confirma. 6. O sistema regista o pedido em "Pendente de Triagem" e confirma ao ator. |
| **Fluxos alternativos** | A1 Canal assistido: o operador da IPSS introduz os dados em nome do utente (passo 3). A2 Consulta recorrente: periodicidade e data-limite; um pedido por ocorrência (BR-08). |
| **Fluxos de exceção** | E1 Antecedência < 24 h: estado "Sob Validação da IPSS" e alerta de validação urgente. E2 **[CR-01]** Hora de recolha indicada depois da calculada: o pedido não é registado. E3 **[CR-01]** Morada sem localização: a hora de recolha é indicada à mão e o pedido fica "Sob Validação da IPSS". |
| **Business Rules** | BR-01, BR-03, BR-07 [CR-01], BR-08 |
| **RNF** | RNF-02 |

#### 3.4.2 UC-05 Calcular e Atribuir Frota/Voluntário (Nuclear)

| | |
|---|---|
| **Ator primário** | Gestor da IPSS |
| **Objetivo** | Corresponder automaticamente o pedido ao voluntário ou viatura adaptada mais adequada. |
| **Pré-condições** | Existem pedidos "Pendente de Triagem"; a disponibilidade de voluntários e frota está atualizada. |
| **Pós-condições** | O pedido fica "Atribuído" a um voluntário, a uma viatura adaptada ou (E1) a um operador de recurso. |
| **Fluxo básico** | 1. O gestor aciona o motor para os pedidos "Pendente de Triagem" (por ordem da hora da consulta). 2. O sistema analisa o grau de mobilidade. 3. O sistema **exclui** os recursos não elegíveis (BR-10: não autorizados, indisponíveis, incompatíveis com a mobilidade — BR-02 — ou com outra missão na janela reservada). 4. O sistema **ordena** os elegíveis pela distância ao ponto de recolha (serviço de mapas) e **desempata** pelo menor nº de missões concluídas nos últimos 30 dias e, depois, pelo identificador (BR-10). 5. O sistema reserva o recurso para a janela do serviço e notifica-o (voluntário) ou ao gestor (viatura de parceiro). 6. O pedido passa a "Atribuído". |
| **Fluxos alternativos** | A1 Viatura adaptada de parceiro: utente com mobilidade severa → só são elegíveis viaturas adaptadas (BR-02); a proximidade não compensa a incompatibilidade. |
| **Fluxos de exceção** | E1 Sem recurso compatível: se faltarem menos de 2 h para a recolha e o utente não exigir viatura adaptada, o sistema aciona o UC-07 (BR-06); caso contrário o pedido fica "Pendente de Triagem" para nova tentativa. |
| **Business Rules** | BR-02, BR-06, BR-10 |
| **RNF** | RNF-01 |
| **Slices** | UC-05.S1 FB (voluntário com veículo próprio); UC-05.S2 FB + A1; UC-05.S3 FB + E1 |

**Dois pedidos para o mesmo recurso:** os pedidos são processados por ordem da consulta; o primeiro reserva o recurso; para o segundo, esse recurso deixa de ser elegível se as janelas se sobrepuserem (BR-10).

#### 3.4.3 UC-08 Realizar Missão de Transporte (Nuclear)

Sem alterações (fluxo básico: aceitar, recolha, chegada, regresso, encerrar; crédito BR-04; RNF-03).

#### 3.4.4 UC-11 Receber Alerta B2B de Fim de Consulta (Nuclear)

Sem alterações (webhook autenticado, correlação pelo nº da consulta, notificação com rota de regresso; BR-05; RNF-04).

#### 3.4.5 UC-02, UC-03, UC-04 (tópicos)

- **UC-02** — FB: acede ao perfil; atualiza grau e condicionantes; o sistema valida e guarda. A1 Cancelar alteração; E1 Campos obrigatórios em falta.
- **UC-03** — FB: "Histórico e Pedidos"; lista; detalhe (recurso, horário, estado). A1 Filtrar por estado; E1 Sem pedidos.
- **UC-04** — FB: acede ao pedido; "Cancelar" com motivo; o sistema notifica o voluntário/frota e muda para "Cancelado". A1 **[CR-01]** Pedido de uma série: cancela só esta ocorrência ou esta e as seguintes. E1 Cancelamento a menos de 2 h **da hora de recolha [CR-01]** ("cancelamento tardio").

#### 3.4.6 UC-06 Gerir Disponibilidade da Frota de Parceiros

| | |
|---|---|
| **Ator primário** | Gestor da IPSS |
| **Objetivo** | Manter o calendário das carrinhas adaptadas de Municípios, IPSS ou Bombeiros. |
| **Pré-condições** | A viatura está registada no catálogo da frota de parceiros. |
| **Pós-condições** | O calendário da viatura reflete os períodos de disponibilidade e de bloqueio. |
| **Fluxo básico** | 1. O gestor acede ao catálogo de frotas de parceiros. 2. Seleciona a viatura e define um período de disponibilidade (dia, hora de início e de fim). 3. O sistema guarda o período e atualiza o calendário da frota híbrida. |
| **Fluxos alternativos** | A1 Bloqueio para manutenção: o gestor bloqueia a viatura num período; nesse período a viatura não está disponível, mesmo que tenha disponibilidade definida. |
| **Fluxos de exceção** | E1 Conflito de horários: um período de disponibilidade que se sobreponha a outro já definido para a mesma viatura é recusado, indicando o período em conflito. |
| **Slices** | UC-06.S1 FB; UC-06.S2 FB + A1 + E1 |

#### 3.4.7 UC-07 Reencaminhar Pedido para Operador de Recurso

| | |
|---|---|
| **Ator primário** | Sistema |
| **Objetivo** | Despachar o pedido para um operador Táxi/TVDE quando a rede principal não responde. |
| **Pré-condições** | O motor de matching não encontrou recurso compatível e aplica-se a BR-06. |
| **Pós-condições** | O pedido fica "Atribuído" ao operador de recurso, com motorista e referência do serviço. |
| **Fluxo básico** | 1. O sistema identifica a ausência de voluntários/frota para um pedido urgente (UC-05 E1). 2. Envia a solicitação ao operador parceiro (API; simulador no projeto). 3. O operador aceita o serviço à tarifa convencionada. 4. O sistema associa o motorista e a referência do serviço ao pedido e notifica o autor do pedido (e o utente, se tiver conta). |
| **Fluxos de exceção** | E1 Recusa do operador por falta de carros (UC-07.S2, adiado). |
| **Slices** | UC-07.S1 FB; UC-07.S2 FB + E1 (adiado) |

#### 3.4.8 UC-15 Aceder à Área do Utente e do Familiar

| | |
|---|---|
| **Ator primário** | Utente; Familiar / Cuidador |
| **Fluxo básico** | 1. Entra na área do utente (mobile-first). 2. O familiar vê os utentes a seu cargo; o utente vê a sua página. 3. Vê os pedidos e o estado. 4. Pode pedir transporte, cancelar ou alterar o perfil. |
| **Fluxos de exceção** | E1 Utente não associado: acesso recusado. |
| **Business Rules** | BR-09 |

Os restantes UC (UC-09, UC-10, UC-12, UC-13, UC-14) mantêm a especificação em tópicos do PDF.

### 3.5 Slices dos casos de utilização

| Slice | UC | Fluxos | Valor entregue | Estado | Épico |
|---|---|---|---|---|---|
| UC-01.S1 | UC-01 | FB | O requerente agenda um transporte com pelo menos 24 h de antecedência | Implementado | #1 |
| UC-01.S2 | UC-01 | FB + A1 | Pedido por telefone (canal assistido) | Implementado | #1 |
| UC-01.S3 | UC-01 | FB + E1 | Pedidos com menos de 24 h vão para validação | Implementado | #1 |
| UC-01.S4 | UC-01 | FB + E2 + E3 [CR-01] | A hora de recolha é calculada para chegar antes da consulta | Implementado (CR-01) | #1 |
| UC-01.S5 | UC-01 | FB + A2 [CR-01] | Uma consulta recorrente é pedida uma só vez | Implementado (CR-01) | #1 |
| UC-02.S1 / S2 | UC-02 | FB; A1 + E1 | Perfil de mobilidade registado e protegido | Implementado | #1 |
| UC-03.S1 / S2 | UC-03 | FB; A1 + E1 | Histórico, filtro e mensagem de vazio | Implementado | #1 |
| UC-04.S1 / S2 | UC-04 | FB; E1 | Cancelamento e cancelamento tardio | Implementado | #1 |
| UC-05.S1 | UC-05 | FB | Atribuição automática a voluntário com veículo próprio | Implementado (revisto MOBI-03) | #1 |
| UC-05.S2 | UC-05 | FB + A1 | Mobilidade severa recebe viatura adaptada | Implementado | #2 |
| UC-05.S3 | UC-05 | FB + E1 | Sem rede disponível, o pedido segue para o UC-07 | Implementado | #2 |
| UC-06.S1 | UC-06 | FB | O gestor define a disponibilidade das viaturas dos parceiros | Implementado | #2 |
| UC-06.S2 | UC-06 | FB + A1 + E1 | Manutenção bloqueia a viatura; conflitos detetados | Implementado | #2 |
| UC-07.S1 | UC-07 | FB | O pedido é assegurado por um táxi/TVDE parceiro | Implementado | #2 |
| UC-07.S2 | UC-07 | FB + E1 | Recusa do operador tratada | Delimitado | #2 (adiado) |
| UC-08.S1 | UC-08 | FB | Missão completa e horas creditadas | Implementado | #1 |
| UC-11.S1 | UC-11 | FB | Aviso de fim de consulta | Implementado | #1 |
| UC-15.S1 / S2 | UC-15 | FB + E1 | Familiar e utente tratam dos transportes | Implementado | #1 |

Restantes slices dos épicos #3 e #4: como no PDF (Delimitado).

### 3.6 Casos de teste (critérios de aceitação)

| ID | Slice | DADO | QUANDO | ENTÃO | BR/RNF |
|---|---|---|---|---|---|
| CT-01.1 **[CR-01]** | UC-01.S1 | Técnico autenticado; a Benedita Sousa tem perfil e consulta no Hospital de Aveiro daqui a 5 dias às 10:30, nº 48213 | Preenche data, hora, unidade, nº e ponto de recolha e confirma o resumo | O pedido fica "Pendente de Triagem", **com a recolha calculada às 10:10**, e o técnico recebe a confirmação | BR-03, BR-07 |
| CT-01.2 | UC-01.S1 | Formulário preenchido com dados válidos | Confirma | Confirmação em menos de 2 s | RNF-02 |
| CT-01.3 | UC-01.S2 | A Benedita liga para a IPSS; operador autenticado | Regista o pedido em nome dela | "Pendente de Triagem", canal "assistido" e operador identificados | BR-03 |
| CT-01.4 | UC-01.S3 | Consulta daqui a 10 horas | Submete | "Sob Validação da IPSS" e alerta de validação urgente | BR-01 |
| CT-01.5 | UC-01.S3 | Consulta daqui a 25 horas | Submete | "Pendente de Triagem", sem validação manual | BR-01 |
| CT-01.6 **[CR-01]** | UC-01.S4 | Consulta daqui a 5 dias às 10:30 (recolha calculada às 10:10) | Antecipa a recolha para as 09:45 e confirma | Pedido com recolha 09:45, indicada como antecipada, no resumo e no detalhe | BR-07 |
| CT-01.7 **[CR-01]** | UC-01.S4 | Consulta às 10:30 (recolha calculada às 10:10) | Indica recolha às 11:00 | Não regista; indica que a recolha não pode ser depois das 10:10 | BR-07 |
| CT-01.8 **[CR-01]** | UC-01.S5 | Primeira consulta 04/01/2027 às 10:30 | "Recorrente, semanal, até 25/01/2027" | 4 pedidos (04, 11, 18, 25/01) "Pendente de Triagem", **cada um com a recolha calculada às 10:10** | BR-07, BR-08 |
| CT-01.9 | UC-01.S5 | Primeira consulta 15/01/2027 | "Recorrente, mensal, até 15/06/2027" | 6 pedidos, dia 15 de janeiro a junho | BR-08 |
| CT-01.10 | UC-01.S5 | Primeira consulta 04/01/2027 | "Recorrente, quinzenal, até 28/12/2026" | Não regista; data-limite tem de ser posterior | BR-08 |
| CT-01.11 **[CR-01]** | UC-01.S4 | A Benedita mora a 0,7 km do Hospital de Aveiro; consulta às 10:30 | O técnico submete sem indicar a recolha | Recolha calculada às 10:10 (5 min de viagem + 15 min de margem), indicada como calculada | BR-07 |
| CT-01.12 **[CR-01]** | UC-01.S4 | A morada do Albano Rocha não tem localização; consulta às 10:30 daqui a 5 dias | O técnico indica a recolha às 09:45 | "Sob Validação da IPSS", motivo "Recolha sem cálculo automático (morada sem localização)", recolha 09:45 | BR-07 |
| CT-02.1 | UC-02.S1 | Gervásio Silva com mobilidade "moderada" | Altera para "severa – cadeira de rodas não dobrável, requer rampa" e guarda | Perfil guardado, visível na consulta seguinte | BR-02 |
| CT-02.2 | UC-02.S2 | Grau alterado, não guardado | "Cancelar" | Dados anteriores mantidos | — |
| CT-02.3 | UC-02.S2 | Edição de um perfil | Apaga a morada de recolha e guarda | Não guarda e indica o campo em falta | — |
| CT-03.1 | UC-03.S1 | 1 "Pendente", 1 "Atribuído", 3 "Concluídos" | Abre o histórico e o pedido "Atribuído" | 5 pedidos; detalhe com voluntário, horário e estado | RNF-02 |
| CT-03.2 | UC-03.S2 | Os mesmos 5 pedidos | Filtra "Concluído" | 3 pedidos | — |
| CT-03.3 | UC-03.S2 | Utente sem pedidos | Abre o histórico | "Não existem pedidos registados" | — |
| CT-04.1 | UC-04.S1 | Pedido "Atribuído", viagem daqui a 2 dias | Cancela com motivo "consulta desmarcada" | "Cancelado"; voluntário notificado e disponível nesse horário | — |
| CT-04.3 **[CR-01]** | UC-04.S1 | Série semanal com consultas a 04, 11, 18 e 25/01/2027 | O técnico cancela a de 11/01 com "esta e as seguintes" | 11, 18 e 25/01 "Canceladas"; 04/01 mantém-se "Pendente de Triagem" | BR-08 |
| CT-04.2 **[CR-01]** | UC-04.S2 | Pedido "Atribuído" com **recolha daqui a 1 hora (consulta daqui a 2 horas)** | Tenta cancelar | "Cancelado" e "cancelamento tardio"; voluntário e Gestor notificados | BR-07 |
| CT-05.1 | UC-05.S1 | Utente com mobilidade ligeira; voluntários com veículo próprio a 3 km e 12 km | Matching | Atribuído ao de 3 km, notificado; "Atribuído" | BR-02, BR-10 |
| CT-05.2 | UC-05.S1 | 100 pedidos "Pendente de Triagem" | Matching | Cada atribuição < 5 s | RNF-01 |
| CT-05.3 | UC-05.S1 | Utente com mobilidade severa; só voluntários com veículo próprio | Matching | Não é atribuído a veículo próprio | BR-02 |
| CT-05.4 | UC-05.S2 | Gervásio (severa); voluntário com carro comum a 1 km; carrinha adaptada da Câmara Municipal de Aveiro disponível a 8 km | Matching | Atribuído à carrinha adaptada (8 km); o carro a 1 km não é considerado | BR-02, BR-10 |
| CT-05.5 | UC-05.S2 | Dois pedidos de utentes com mobilidade severa no mesmo dia (consultas 10:30 e 11:00, recolhas 09:45 e 10:15) e uma só carrinha adaptada | Matching | O da consulta das 10:30 fica com a carrinha; o outro não é atribuído | BR-10 |
| CT-05.6 | UC-05.S1 (rev. MOBI-03) | Dois voluntários a 3 km da recolha: Carlos Mendes com 4 missões concluídas nos últimos 30 dias e Sofia Martins com 1 | Matching | Atribuído à Sofia Martins | BR-10 |
| CT-05.7 | UC-05.S1 (rev. MOBI-03) | O Carlos (3 km) tem missão com recolha às 09:45 e consulta às 10:30 (reservado até 12:30); novo pedido no mesmo dia com recolha às 12:00 | Matching | Atribuído ao Rui Almeida (12 km), não ao Carlos | BR-10 |
| CT-05.8 | UC-05.S3 | Utente com mobilidade ligeira; nenhum voluntário disponível; recolha daqui a 1h30 | Matching | Pedido reencaminhado para o operador de recurso (UC-07) | BR-06 |
| CT-05.9 | UC-05.S3 | Igual ao CT-05.8, mas a recolha é daqui a 2 dias | Matching | O pedido continua "Pendente de Triagem" | BR-06 |
| CT-06.1 | UC-06.S1 | Carrinha adaptada AA-11-22 da Câmara Municipal de Aveiro | O gestor define disponibilidade para 15/01/2027, 08:00–18:00 | O período fica registado no calendário da viatura | — |
| CT-06.2 | UC-06.S2 | A carrinha tem disponibilidade em 15/01/2027, 08:00–18:00 | O gestor bloqueia-a para manutenção nesse dia | Fica "Em manutenção" e indisponível às 10:30 desse dia | — |
| CT-06.3 | UC-06.S2 | Já existe disponibilidade 08:00–18:00 em 15/01/2027 | O gestor define 12:00–20:00 no mesmo dia | Recusado, com indicação do conflito com 08:00–18:00 | — |
| CT-07.1 | UC-07.S1 | Pedido urgente sem voluntário nem viatura (CT-05.8) | O sistema reencaminha e o operador "Táxis Aveiro" aceita | Pedido "Atribuído" ao operador, com motorista, referência e tarifa; autor do pedido notificado | BR-06 |
| CT-08.1 | UC-08.S1 | Missão atribuída, GPS ligado | Aceita, recolha, chegada, regresso, encerra (2h10) | "Concluída" e 2h15 creditadas | BR-04 |
| CT-08.2 | UC-08.S1 | Notificação de missão | Aceita na App | Em no máximo 3 toques | RNF-03 |
| CT-11.1 | UC-11.S1 | Missão em curso; consulta nº 48213; voluntário libertado | Evento autenticado "fim de consulta" nº 48213 | Notificação com rota de regresso; carimbos registados | BR-05 |
| CT-11.2 | UC-11.S1 | Igual ao CT-11.1 | Evento recebido | Notificação na App em menos de 3 s | RNF-04 |
| CT-15.1 | UC-15.S1 | Joana Sousa associada à Benedita | Pede transporte para a Benedita | "Pendente de Triagem", em nome da Benedita, autora Joana | BR-09 |
| CT-15.2 | UC-15.S1 | Joana não associada ao Gervásio | Abre os pedidos do Gervásio | Acesso recusado | BR-09 |
| CT-15.3 | UC-15.S1 | Joana associada à Benedita | Acrescenta "usa andarilho" e guarda | Perfil atualizado | BR-09 |
| CT-15.4 | UC-15.S2 | Benedita com conta de utente | Pede transporte para si | "Pendente de Triagem" em nome dela | BR-09 |
| CT-15.5 | UC-15.S2 | Benedita com 2 pedidos; Gervásio com 1 | Abre a área e cancela um | Vê só os seus 2; o cancelado fica "Cancelado" | BR-09 |

### 3.7 Correspondência com o OpenSpec e rastreabilidade

| Elemento da SRS | OpenSpec |
|---|---|
| Caso de utilização | Capability `openspec/specs/<capability>/spec.md` |
| Slice | Change `openspec/changes/<slice>/` (arquivada após verificação) |
| Fluxos do slice | Requirement (ADDED; MODIFIED quando altera um existente) |
| Caso de teste | Scenario com o mesmo ID; teste Pest e teste Playwright com o ID no título (ADR-002) |
| Pedido de alteração | `docs/cr/CR-nn.md` + change com MODIFIED |

| UC | Slices | Casos de teste | Capability | Testes |
|---|---|---|---|---|
| UC-01 | S1–S5 | CT-01.1–CT-01.12 | `transporte-assistido` | `tests/Feature/UC01`, `e2e/uc01.spec.ts`, `e2e/cr01.spec.ts` |
| UC-02 | S1–S2 | CT-02.1–CT-02.3 | `perfil-utente` | `tests/Feature/UC02`, `e2e/uc02.spec.ts` |
| UC-03 | S1–S2 | CT-03.1–CT-03.3 | `transporte-assistido` | `tests/Feature/UC03`, `e2e/uc03.spec.ts` |
| UC-04 | S1–S2 | CT-04.1–CT-04.3 | `transporte-assistido` | `tests/Feature/UC04`, `e2e/uc04.spec.ts`, `e2e/cr01.spec.ts` |
| UC-05 | S1–S3 | CT-05.1–CT-05.9 | `transporte-assistido` | `tests/Feature/UC05`, `e2e/uc05.spec.ts`, `e2e/api/uc05.api.spec.ts` |
| UC-06 | S1–S2 | CT-06.1–CT-06.3 | `frota-parceiros` | `tests/Feature/UC06`, `e2e/uc06.spec.ts` |
| UC-07 | S1 | CT-07.1 | `operador-recurso` | `tests/Feature/UC07`, `e2e/uc07.spec.ts` |
| UC-08 | S1 | CT-08.1–CT-08.2 | `execucao-missao` | `tests/Feature/UC08`, `e2e/uc08.spec.ts`, `e2e/api/uc08.api.spec.ts` |
| UC-11 | S1 | CT-11.1–CT-11.2 | `integracao-hospitalar-b2b` | `tests/Feature/UC11`, `e2e/uc11.spec.ts`, `e2e/api/uc11.api.spec.ts` |
| UC-15 | S1–S2 | CT-15.1–CT-15.5 | `area-utente` | `tests/Feature/UC15`, `e2e/uc15.spec.ts` |

## 4 Especificação suplementar

### 4.1 Regras do negócio

| ID | Descrição | UC |
|---|---|---|
| BR-01 | Antecedência: pedidos normais exigem 24 h; prazos inferiores ficam sujeitos a aprovação manual da IPSS ("Sob Validação da IPSS"). | UC-01 |
| BR-02 | Prioridade de frota adaptada: utentes com mobilidade **severa** só podem ser transportados em viatura adaptada (rampa/elevador); voluntários em carro próprio cobrem só a ligeira e a moderada. É uma condição de exclusão, não um peso. | UC-05, UC-06 |
| BR-03 | Elegibilidade social: acesso exclusivo a utentes sinalizados por instituições parceiras. | UC-01, UC-02 |
| BR-04 | Banco de Tempo: cada missão concluída credita o tempo de serviço (do check-in de recolha à conclusão), arredondado por excesso a blocos de 15 min. | UC-08, UC-09 |
| BR-05 | Tempo de espera retido: no máximo 15 min após o alerta B2B. | UC-11, UC-12 |
| BR-06 | Operador de recurso: se não houver voluntário nem frota social compatível e faltarem menos de 2 h para a recolha, o sistema aciona um Táxi/TVDE parceiro. Não se aplica a utentes com mobilidade severa (o táxi não é viatura adaptada — BR-02): o pedido fica pendente e o gestor é alertado. *(clarificação, 2026-12-09)* | UC-05, UC-07 |
| BR-07 **[CR-01]** | Hora de recolha: calculada automaticamente = hora da consulta − 15 min − tempo de viagem (distância da morada do utente à unidade de saúde, a 30 km/h, arredondado por excesso a 5 min). O requerente só a pode antecipar. Sem localização da morada, é indicada à mão e o pedido fica "Sob Validação da IPSS". É a hora da viagem para efeitos de cancelamento tardio. | UC-01, UC-04, UC-08 |
| BR-08 **[CR-01]** | Consultas recorrentes: semanal, quinzenal ou mensal (último dia do mês quando o dia não existe); data-limite incluída, igual ou posterior à primeira consulta e no máximo 12 meses depois; nenhuma data é excluída automaticamente (a série reproduz o calendário da unidade de saúde); cada ocorrência é um pedido independente, com a sua recolha calculada e o seu estado (BR-01); cancela-se uma ocorrência ou esta e as seguintes. | UC-01, UC-04 |
| BR-09 | Acesso do utente e do familiar: o utente só acede aos seus dados; o familiar só aos utentes associados pela IPSS. | UC-15, UC-01 a UC-04 |
| BR-10 **(nova, MOBI-03)** | Seleção de recurso: (1) **exclusão** — não autorizados, sem disponibilidade, incompatíveis com a mobilidade (BR-02), viaturas em manutenção ou com outra missão ativa cuja janela se sobreponha; (2) **ordenação** — menor distância ao ponto de recolha (serviço de mapas); (3) **desempate** — menos missões concluídas nos últimos 30 dias, depois o identificador mais baixo. **Janela reservada** por missão: da hora de recolha até à hora da consulta + 2 h (consulta e regresso). | UC-05 |

### 4.2 Requisitos não funcionais

| ID | Categoria | Métrica |
|---|---|---|
| RNF-01 | Desempenho (UC-05) | Cálculo do matching < 5 s para 100 % dos pedidos |
| RNF-02 | Desempenho | Páginas e formulários < 2 s |
| RNF-03 | Usabilidade (UC-08) | Ações do voluntário em ≤ 3 toques |
| RNF-04 | Confiabilidade (UC-11) | Notificação de alta na App < 3 s |
| RNF-05 | Segurança / Privacidade | Dados pessoais e médicos cifrados em trânsito e em repouso; acesso por perfil |
| RNF-06 | Disponibilidade | ≥ 99,5 % entre as 07:00 e as 20:00 |

### 4.3 Restrições de implementação e integrações

- Portal web e aplicação móvel; RGPD com alojamento na UE; acessibilidade sénior (WCAG 2.1 AA, ≤ 3 toques).
- Integrações: Sistema Hospitalar (webhooks/API REST), serviço de mapas, operadores Táxi/TVDE (API), Plataforma Municipal de Recompensas — todas através de adaptadores com simulador (ADR-005).

## 5 Modelo do domínio

Conceitos (figura no PDF): **Utente** (grau de mobilidade, condicionantes, IPSS), **IPSS**, **PedidoTransporte** (consulta, **hora de recolha [CR-01]**, série recorrente, estado, canal), **ConsultaMedica / UnidadeSaude**, **Voluntario**, **Missao** (recurso: voluntário ou viatura; estados e carimbos), **ViaturaAdaptada** e **PeriodoViatura** (disponibilidade ou manutenção — UC-06), **ServicoRecurso** (operador Táxi/TVDE, motorista, referência, tarifa — UC-07), **NotificacaoB2B / EventoB2B**, **BancoTempo** (movimentos), **Voucher**, **Familiar ↔ Utente** (UC-15).
