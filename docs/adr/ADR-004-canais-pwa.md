# ADR-004: Uma aplicação web com áreas por perfil; App do Voluntário como PWA

- **Estado:** Aceite (2026-11-18); a área `/utente` e o perfil Familiar/Cuidador foram antecipados pelo ADR-008 (2026-12-02)
- **Requisitos relacionados:** RNF-03, RT-1; restrição 4.3 (Web e Mobile, acessibilidade sénior)

## Contexto
A SRS exige um Portal Web para as IPSS/Lares e uma aplicação móvel para os voluntários. O projeto exige que a aplicação seja testável com Playwright. Os médicos não interagem diretamente com o sistema: o ator é o Sistema Hospitalar, através da API B2B.

## Decisão
- Uma única aplicação web com áreas por perfil, escolhidas após o login. No 1.º incremento existem duas áreas web autenticadas: `/portal` (Técnico Social, Operador da IPSS e Gestor da IPSS, com rotas por perfil como `/portal/matching`) e `/voluntario` (App do Voluntário). Ficam para incrementos seguintes as áreas dedicadas `/utente` (Utente), `/unidade` (Responsável da Unidade de Saúde), eventual separação `/gestao` e o perfil Familiar/Cuidador.
- A **App do Voluntário é uma PWA** mobile-first, instalável no ecrã inicial, com uma ação principal por ecrã (aceitar, check-in, concluir), de forma a cumprir as ≤ 3 interações do RNF-03.
- O Sistema Hospitalar não tem interface: integra apenas por webhook (ADR-003, E5 2.4).

## Alternativas consideradas
- **App nativa (Flutter/React Native):** acesso total ao dispositivo, mas não é testável com Playwright e obriga a uma segunda *codebase* e a publicação nas lojas.
- **Aplicações web separadas por ator:** duplicam a autenticação, os componentes e o *deploy*.

## Consequências
- (+) Toda a UI é testável com Playwright, incluindo a App em *viewport* móvel.
- (+) Os componentes acessíveis (WCAG 2.1 AA) são partilhados entre áreas.
- (−) O acesso a GPS em segundo plano e o push em iOS são limitados numa PWA. Mitigação: polling (ADR-006) e navegação por link para a app de mapas do telemóvel.
