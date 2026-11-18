# ADR-003: Monólito modular com API REST para a App e para integrações

- **Estado:** Proposto (2026-11-18)
- **Requisitos relacionados:** RNF-02, RNF-04, RNF-06; restrição 4.3 (integração B2B)

## Contexto
O sistema tem vários atores e canais (portal, App do Voluntário, sistemas hospitalares) e vários domínios (pedidos, matching, missões, banco de tempo, B2B). A equipa é pequena e o prazo é curto, mas os incrementos seguintes não devem obrigar a reescrever a aplicação.

## Decisão
- Um **monólito modular** em camadas: UI → *Controllers*/API → Serviços de domínio (um módulo por área) → Infraestrutura (persistência e adaptadores).
- Cada módulo fica em `app/Modules/<Modulo>/` (Models, Services, Http). Os módulos colaboram através dos serviços públicos uns dos outros e não acedem às tabelas de outros módulos.
- O **Portal Web** usa rotas web (`/portal/...`) renderizadas no servidor, que chamam os serviços diretamente.
- A **API REST `/api/v1`** é a interface de serviços para a App do Voluntário (PWA) e para os sistemas externos (B2B). Não se criam endpoints fora do contrato (E5, secção 3.1).
- No 1.º incremento, o matching corre de forma síncrona quando é acionado (pelo Gestor ou logo a seguir à submissão do pedido). Passar a execução periódica ou em *queue* exige um ADR novo.

## Alternativas consideradas
- **Microserviços:** escalabilidade independente, mas custo operacional (vários *deploys*, BD distribuída, comunicação assíncrona) desproporcionado ao projeto.
- **SPA + API para toda a UI:** separação total, mas duplica validações e atrasa o 1.º incremento.

## Consequências
- (+) Um só *deploy*, uma só BD e transações simples (ex.: concluir a missão e creditar as horas na mesma transação).
- (+) A API já é o contrato estável para parceiros B2B e para uma futura app nativa.
- (−) As fronteiras entre módulos dependem de disciplina (revisão de código), porque nenhum mecanismo da *framework* as garante.
