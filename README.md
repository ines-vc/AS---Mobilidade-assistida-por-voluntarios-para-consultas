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


## Aplicação (1.º incremento)

Código em [`mobiassiste/`](mobiassiste/) — Laravel 13 + Blade/Tailwind + Pest (ver [ADR-001](docs/adr/ADR-001-stack.md)). Desenho: [`assets/E5-Desenho.md`](assets/E5-Desenho.md).

Só é preciso Docker:

```sh
cd mobiassiste
cp .env.example .env
docker compose run --rm app sh -c "composer install && php artisan key:generate"
docker compose up                                   # http://localhost:8000/portal/unidades-saude
docker compose run --rm app php artisan test        # testes de funcionalidade (Pest)
docker compose --profile e2e run --rm e2e           # testes Playwright à API e de ponta a ponta (ADR-002)
docker compose --profile e2e run --rm e2e npx playwright test --grep "CT-05"   # só os de um UC
```

Agente/modelo: Claude Code (Claude Opus 5.5); OpenSpec 1.13.0.

Verificação: pipeline em `.github/workflows/ci.yml` (OpenSpec `validate --strict`, compilação, Pest e Playwright) em cada pull request e no `main`. Requisitos: [`docs/srs/E4b-SRS.md`](docs/srs/E4b-SRS.md); pedidos de alteração: [`docs/cr/`](docs/cr/).
