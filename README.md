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

Código em [`mobiassiste/`](mobiassiste/) — Laravel 13 + Blade/Tailwind + Pest (ver [ADR-001](docs/adr/ADR-001-stack.md)). Desenho: [`docs/design/E5-Desenho.md`](docs/design/E5-Desenho.md).

Só é preciso Docker:

```sh
cd mobiassiste
cp .env.example .env
docker compose run --rm app sh -c "composer install && php artisan key:generate"
docker compose up                                   # http://localhost:8000/portal/unidades-saude
docker compose run --rm app php artisan test        # corre os testes (Pest)
```

Agente/modelo: Claude Code (Claude Opus 5.5); OpenSpec 1.13.0.
