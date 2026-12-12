# Design: CR-01 - Cálculo automático da recolha e consultas recorrentes

## Context

Registo do pedido: `docs/cr/CR-01.md`. A primeira change do CR (`cr-01-hora-recolha`) introduziu a hora de recolha indicada pelo requerente; o promotor pediu cálculo automático (SCRUM-43, comentários de 2026-12-02 e 2026-12-09). Esta change conclui o CR.

## Módulos afetados (E5 2.3)

- Pedidos, Infraestrutura/Mapas (`MapsGateway::distanciaKm`), IntegracaoSaude (coordenadas da unidade).

## Endpoints e rotas

- Sem endpoints novos. O cancelamento aceita `ambito` (`esta` por omissão, `seguintes`).

## ADR aplicáveis

- ADR-005 (distância pelo simulador de mapas), ADR-003, ADR-002 (testes). Sem desvio à arquitetura: não há ADR novo.

## Decisions (do grupo, 2026-12-09)

- **Cálculo (BR-07):** recolha = consulta − 15 min de margem − tempo de viagem; tempo de viagem = distância em linha reta da morada do utente à unidade de saúde (`SimuladorMaps`) a 30 km/h, arredondado por excesso a múltiplos de 5 min. Parâmetros em `config/mobiassiste.php` (`recolha_margem_minutos`, `recolha_velocidade_kmh`, `recolha_arredondamento_minutos`). Ex.: Benedita a 0,7 km do Hospital de Aveiro → 5 min → consulta 10:30 → recolha 10:10.
- **Ajuste:** o requerente só pode antecipar a recolha (hora ≤ calculada); uma hora posterior à calculada é recusada com a hora calculada na mensagem.
- **Sem localização da morada:** a hora é obrigatória e indicada à mão; o pedido fica "Sob Validação da IPSS" com `motivo_validacao` e os gestores são alertados.
- **Origem da hora** guardada em `recolha_origem` (`calculada`, `antecipada`, `manual`) e mostrada no resumo e no detalhe — distingue "hora fornecida" de "hora calculada".
- **Recorrência:** cada ocorrência tem a sua recolha calculada e o seu estado (BR-01 por ocorrência). Nenhuma data é excluída automaticamente: a série reproduz o calendário da unidade de saúde; uma data sem consulta cancela-se individualmente.
- **Cancelar série:** "esta e as seguintes" cancela a ocorrência e as posteriores ainda canceláveis, cada uma com as regras do UC-04 (incluindo o cancelamento tardio); anteriores e concluídas mantêm-se.

## Risks / Trade-offs

- A distância em linha reta subestima o percurso real; a margem de 15 min absorve parte do erro. Com o serviço de mapas real (ADR-005), o tempo de viagem passa a vir do fornecedor.
- O ponto de recolha continua a ser a morada do utente por omissão (editável); as coordenadas usadas são as da morada registada no perfil.
