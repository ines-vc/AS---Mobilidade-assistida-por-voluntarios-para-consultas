# MobiAssiste — instruções para agentes

- Ambiente: **Docker** (não instalar PHP/Composer localmente). `docker compose up` arranca a app; `docker compose exec app php artisan test` corre os testes (Pest).
- Arquitetura: `docs/design/E5-Desenho.md` e ADR em `docs/adr/`. Monólito modular — código de domínio em `app/Modules/<Modulo>/` (Models, Services, Http); adaptadores externos em `app/Infraestrutura/`.
- Contrato da API: E5, secção 3.1. Não criar endpoints fora do contrato.
- Processo: OpenSpec (`openspec/`). Cada slice é uma change; um teste por *scenario*, com o nome iniciado pelo ID do caso de teste (CT-nn.k) e os valores da SRS.
- Regras de negócio vêm da SRS; o agente não decide regras — pergunta ao grupo.
- Idioma: Português de Portugal.
