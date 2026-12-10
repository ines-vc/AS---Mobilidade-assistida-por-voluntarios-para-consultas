import { test, expect } from '@playwright/test';
import { cenario } from '../support/apoio';

/* UC-08 — testes à API da App do Voluntário (/api/v1/missoes) */

test('CT-08.1 Conclusão pela API passa a missão a Concluída', async ({ request }) => {
    const { missao_id, token_voluntario } = await cenario(request, 'missao-em-regresso');
    const r = await request.post(`/api/v1/missoes/${missao_id}/conclusao`, {
        headers: { Authorization: `Bearer ${token_voluntario}`, Accept: 'application/json' },
    });
    expect(r.status()).toBe(200);
    expect((await r.json()).missao.estado).toBe('Concluída');
});

test('CT-08.2 Aceitação é um único pedido à API', async ({ request }) => {
    const { missao_id, token_voluntario } = await cenario(request, 'missao-atribuida');
    const r = await request.post(`/api/v1/missoes/${missao_id}/aceitacao`, {
        headers: { Authorization: `Bearer ${token_voluntario}`, Accept: 'application/json' },
    });
    expect(r.status()).toBe(200);
    expect((await r.json()).missao.estado).toBe('Aceite');
});

test('UC-08 Etapa fora de ordem devolve 422', async ({ request }) => {
    const { missao_id, token_voluntario } = await cenario(request, 'missao-atribuida');
    const r = await request.post(`/api/v1/missoes/${missao_id}/conclusao`, {
        headers: { Authorization: `Bearer ${token_voluntario}`, Accept: 'application/json' },
    });
    expect(r.status()).toBe(422);
});
