# MobiAssiste — aplicação

Aplicação Laravel do projeto MobiAssiste. Instruções de execução, contas de teste, máquina de referência e uso de IA no [README do repositório](../README.md); arquitetura em [`assets/E5-Desenho.md`](../assets/E5-Desenho.md) e decisões em [`docs/adr/`](../docs/adr/).

```sh
docker compose up                                   # http://localhost:8000/login
docker compose run --rm app php artisan test        # Pest
docker compose --profile e2e run --rm e2e           # Playwright (API e ponta a ponta)
```
