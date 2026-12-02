# ADR-008: Área do Utente e do Familiar/Cuidador no 1.º incremento

- **Estado:** Aceite (2026-12-02) — substitui, no ponto da área `/utente` e do perfil Familiar/Cuidador, o ADR-004
- **Origem:** change request CR-03 (`docs/srs/CR-alteracoes-SRS.md`), UC-15, BR-09
- **Requisitos relacionados:** RNF-02, RNF-03, RNF-05; restrição 4.3 (acessibilidade sénior)

## Contexto
O ADR-004 deixava a área `/utente` e o perfil Familiar/Cuidador para incrementos seguintes. O grupo decidiu (CR-03) que o utente e o familiar têm de usar a aplicação já: pedir transporte, ver e cancelar pedidos e manter o perfil de mobilidade, sem depender do técnico social.

## Decisão
- Nova área **`/utente`**, mobile-first (letra grande, um passo por ecrã), para os perfis `utente` e `familiar`, dentro da mesma aplicação web (mantém-se o ADR-004 para as restantes áreas).
- **Acesso (BR-09):** o utente só acede à sua ficha (`users.utente_id`); o familiar só aos utentes que a IPSS lhe associou (tabela `familiar_utente`). A regra fica num único sítio, `PerfilUtenteService::podeVer`, usada pelo Portal e pela área do utente.
- **Reutilização:** a área usa os mesmos serviços (`PedidoService`, `PerfilUtenteService`) e os mesmos campos de formulário (`pedidos/_campos`) do Portal; só as vistas são próprias. Rotas web renderizadas no servidor (ADR-003), sem novos endpoints na API.
- **Contas:** criadas pela IPSS; no 1.º incremento, pelos *seeders*.

## Alternativas consideradas
- **Dar acesso ao Portal ao utente e ao familiar:** interface pensada para técnicos (desktop, muitas opções), pouco adequada a seniores (RNF-03).
- **App separada para utentes:** segunda *codebase* e duplicação de validações (rejeitada no ADR-004).

## Consequências
- (+) Os utentes e familiares tratam dos transportes sem telefonar à IPSS.
- (+) As regras de negócio continuam num só sítio; testes de acesso cobrem as duas áreas.
- (−) Mais uma área para manter acessível; a avaliação WCAG com Playwright/axe fica para a Iteração 5.
- (−) Sem auto-registo: a IPSS tem de criar as contas e associar os familiares (gestão de contas fica para um UC futuro).
