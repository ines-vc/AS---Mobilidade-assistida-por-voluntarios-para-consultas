import { test, expect } from '@playwright/test';
import { cenario } from '../support/apoio';

/* UC-05 — teste à API: POST /api/v1/matching/execucoes (RNF-01) */

test('CT-05.2 Cada atribuição em menos de 5 segundos', async ({ request }) => {
    const { token_gestor } = await cenario(request, 'cem-pedidos');

    const resposta = await request.post('/api/v1/matching/execucoes', {
        headers: { Authorization: `Bearer ${token_gestor}`, Accept: 'application/json' },
    });
    expect(resposta.status()).toBe(200);
    const { atribuicoes } = await resposta.json();

    expect(atribuicoes).toHaveLength(100);
    for (const a of atribuicoes) {
        expect(a.atribuido).toBe(true);
        expect(a.duracao_ms).toBeLessThan(5000);
    }
});

test('UC-05 Só o Gestor da IPSS aciona o matching pela API', async ({ request }) => {
    await cenario(request, 'base');
    const resposta = await request.post('/api/v1/matching/execucoes', { headers: { Accept: 'application/json' } });
    expect(resposta.status()).toBe(401);
});

test('CT-05.6 Desempate pelo voluntário com menos missões nos últimos 30 dias', async ({ request }) => {
    const c = await cenario(request, 'desempate-missoes');
    const r = await request.post('/api/v1/matching/execucoes', { headers: { Authorization: `Bearer ${c.token_gestor}`, Accept: 'application/json' } });
    const a = (await r.json()).atribuicoes.find((x) => x.pedido_id === c.pedido_id);
    expect(a.recurso).toBe('Sofia Martins');
    expect(a.distancia_km).toBe(3);
});

test('CT-05.7 Janela reservada até à consulta + 2 h exclui o voluntário', async ({ request }) => {
    const c = await cenario(request, 'janela-reservada');
    const r = await request.post('/api/v1/matching/execucoes', { headers: { Authorization: `Bearer ${c.token_gestor}`, Accept: 'application/json' } });
    const a = (await r.json()).atribuicoes.find((x) => x.pedido_id === c.pedido_id);
    expect(a.recurso).toBe('Rui Almeida');
});
