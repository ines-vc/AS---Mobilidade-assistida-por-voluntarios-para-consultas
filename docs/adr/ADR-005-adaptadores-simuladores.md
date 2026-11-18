# ADR-005: Sistemas externos através de adaptadores, com simulador

- **Estado:** Proposto (2026-11-18)
- **Requisitos relacionados:** RNF-01; restrição 4.3 (Google Maps, API B2B Hospitalar, Táxi/TVDE, Plataforma Municipal)

## Contexto
O matching precisa de distâncias, o UC-11 recebe eventos hospitalares, o UC-07 contacta operadores Táxi/TVDE e o UC-10 usa a plataforma municipal. As APIs reais são pagas, lentas ou ainda não estão disponíveis, e os testes têm de usar os valores exatos dos casos de teste.

## Decisão
- Cada sistema externo é acedido através de uma interface (`MapsGateway`, `TransporteRecursoGateway`, `RecompensasGateway`, `PushGateway`), registada no *service container* do Laravel. A implementação é escolhida por configuração (`.env`).
- No desenvolvimento e nos testes usa-se o **simulador**:
  - `SimuladorMaps`: distância Haversine a partir das coordenadas guardadas; tempo estimado a velocidade média fixa.
  - **Simulador do Sistema Hospitalar:** comando `php artisan simular:fim-consulta {numero}` (e botão numa página só de *dev*), que envia um webhook assinado para a API, como faria o hospital.
- As implementações reais (ex.: `GoogleMapsGateway`) entram em incrementos seguintes, sem alterar os módulos de domínio.

## Alternativas consideradas
- **Chamar as APIs reais diretamente nos serviços:** testes lentos, não determinísticos e com custos; o domínio ficaria acoplado ao fornecedor.

## Consequências
- (+) Testes determinísticos (ex.: CT-05.1 com voluntários a 3 km e a 12 km).
- (+) O matching não depende da latência de rede, o que ajuda a cumprir o RNF-01.
- (+) Trocar de fornecedor não afeta o domínio.
- (−) É preciso manter o simulador coerente com o comportamento real (testes de contrato no futuro).
