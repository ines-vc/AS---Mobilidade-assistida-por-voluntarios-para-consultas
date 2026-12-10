import { test, expect } from '@playwright/test';
import { cenario, assinar } from '../support/apoio';

/* UC-11 — testes à API B2B (POST /api/v1/b2b/hospital/eventos, E5 2.4) */

function evento(numero = '48213') {
    return JSON.stringify({ id_evento: `evt-${Date.now()}`, tipo: 'fim_consulta', numero_consulta: numero, ocorrido_em: new Date().toISOString() });
}

test('CT-11.1 Evento autenticado de fim de consulta é aceite e notifica o voluntário', async ({ request }) => {
    const c = await cenario(request, 'missao-em-consulta');
    const corpo = evento('48213');
    const r = await request.post('/api/v1/b2b/hospital/eventos', {
        headers: { 'Content-Type': 'application/json', 'X-Unidade-Id': String(c.unidade_id), 'X-Assinatura': assinar(corpo, c.segredo_b2b) },
        data: corpo,
    });
    expect(r.status()).toBe(202);
    expect((await r.json()).missao_id).toBe(c.missao_id);

    const n = await request.get('/api/v1/notificacoes', { headers: { Authorization: `Bearer ${c.token_voluntario}`, Accept: 'application/json' } });
    const fim = (await n.json()).notificacoes.find((x) => x.tipo === 'fim_consulta');
    expect(fim.mensagem).toContain('48213');
    expect(fim.dados.url_rota).toMatch(/^https:\/\/www\.google\.com\/maps\/dir\//);
});

test('UC-11 Assinatura inválida é recusada com 401', async ({ request }) => {
    const c = await cenario(request, 'missao-em-consulta');
    const r = await request.post('/api/v1/b2b/hospital/eventos', {
        headers: { 'Content-Type': 'application/json', 'X-Unidade-Id': String(c.unidade_id), 'X-Assinatura': 'falsa' },
        data: evento('48213'),
    });
    expect(r.status()).toBe(401);
});
