# Experiência de concorrência do matching (UC-05, BR-10)

Responde ao SCRUM-31 e às issues MOBI-03/MOBI-05: *«que estado ficam a ter os dois pedidos quando a mesma janela e o mesmo voluntário são disputados por duas atribuições em simultâneo no PostgreSQL?»* e *«a garantia é a mesma em SQLite e PostgreSQL?»*.

## Cenário

- Um só voluntário disponível: **Carlos Mendes** (3 km).
- Dois pedidos "Pendente de Triagem" no mesmo dia, com janelas reservadas sobrepostas (BR-10): Benedita Sousa (consulta 10:30, recolha 09:45 → janela 09:45–12:30) e Maria Ferreira (consulta 11:00, recolha 10:15 → janela 10:15–13:00).
- **Dois processos PHP arrancam ao mesmo tempo**, cada um com `php artisan matching:atribuir <pedido>`. Para garantir que as transações se sobrepõem de facto, cada processo fica 1,5 s com a transação aberta depois de fazer os bloqueios (`MOBIASSISTE_MATCHING_PAUSA_MS`, 0 em funcionamento normal).
- **Resultado esperado (BR-10):** exatamente uma missão do Carlos; um pedido "Atribuído" e o outro "Pendente de Triagem"; nenhum processo termina com erro.

## Como correr

```sh
cd mobiassiste
docker compose --profile pg run --rm app-pg            # PostgreSQL 17
touch database/concorrencia.sqlite
docker compose --profile pg run --rm --no-deps -e DB_CONNECTION=sqlite -e DB_DATABASE=/app/database/concorrencia.sqlite app-pg   # SQLite
echo $?   # 0 = conforme; 1 = BR-10 violada ou um processo falhou com erro
```

O comando `matching:experiencia-concorrencia` apaga e recria a base de dados (só corre com `APP_ENV=concorrencia` ou `e2e`). Corre também no pipeline (job "Concorrência do matching").

## Resultados (2026-12-09, máquina de referência do README)

**Antes da correção** (SQLite com `transaction_mode = DEFERRED` e sem `busy_timeout`):

| Motor | Pedido A | Pedido B | Estado final | Leitura |
|---|---|---|---|---|
| PostgreSQL 17.12 | 0 → 1555 ms, atribuído ao Carlos | 1 → 3073 ms, não atribuído, sem erro | 1 missão; A "Atribuído", B "Pendente" | O B **esperou** pelo bloqueio (`SELECT … FOR UPDATE`) e, ao continuar, viu o Carlos ocupado. Exclusividade por desenho. |
| SQLite 3.53.4 | 0 → 1532 ms, atribuído ao Carlos | 0 → 1518 ms, **erro** `database is locked` ao inserir a missão do Carlos | 1 missão | O B **não esperou**: escolheu também o Carlos (leitura desatualizada) e só não houve dupla atribuição porque a escrita falhou. O vencedor variou entre execuções. Exclusividade por acaso. |

**Depois da correção** (SQLite com `transaction_mode = IMMEDIATE` e `busy_timeout = 5000`), 3 execuções em cada motor:

| Motor | Primeiro a terminar | Segundo | Estado final | Saída |
|---|---|---|---|---|
| PostgreSQL 17.12 | ≈ 1553 ms, atribuído ao Carlos | ≈ 3066–3071 ms, não atribuído, sem erro | 1 missão; um "Atribuído", outro "Pendente" | 0 (×3) |
| SQLite 3.53.4 | ≈ 1534 ms, atribuído ao Carlos | ≈ 3056–3059 ms, não atribuído, sem erro | 1 missão; um "Atribuído", outro "Pendente" | 0 (×3) |

O segundo processo termina cerca de 1,5 s depois do primeiro: é o tempo que esperou pela transação do primeiro. Os testes Pest (62) e Playwright (50) continuam a passar com a nova configuração.

## Porque funciona

- `MatchingService::atribuir` abre uma transação, bloqueia o pedido e os candidatos (`lockForUpdate()`) e só depois verifica as janelas ocupadas (`MissaoService::ocupadoNaJanela`).
- **PostgreSQL:** o `FOR UPDATE` faz o segundo processo esperar pelo *commit* do primeiro; em *read committed* volta a ler as missões e vê a do Carlos.
- **SQLite:** ignora o `FOR UPDATE`; com `IMMEDIATE`, cada transação reserva a escrita no início, pelo que o segundo processo espera (até 5 s, `busy_timeout`) antes de ler os candidatos.

## Limites

- A pausa artificial alarga a janela de concorrência para tornar o resultado reprodutível; sem ela, a sobreposição é rara mas possível.
- Dois processos numa só máquina; não mede carga nem bloqueios entre muitas execuções.
- Com `IMMEDIATE`, as transações em SQLite são serializadas: adequado ao desenvolvimento e à demonstração; em produção usa-se PostgreSQL (ADR-001).
