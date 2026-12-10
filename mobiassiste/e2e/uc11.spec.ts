import { test, expect } from '@playwright/test';
import { cenario, contas, entrar, assinar } from './support/apoio';

/* UC-11 Receber Alerta B2B de Fim de Consulta — App do Voluntário com o simulador do hospital */

async function enviarFimConsulta(request, c: Record<string, any>, numero = '48213') {
    const corpo = JSON.stringify({ id_evento: `evt-${Date.now()}`, tipo: 'fim_consulta', numero_consulta: numero, ocorrido_em: new Date().toISOString() });
    return request.post('/api/v1/b2b/hospital/eventos', {
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-Unidade-Id': String(c.unidade_id), 'X-Assinatura': assinar(corpo, c.segredo_b2b) },
        data: corpo,
    });
}

test('CT-11.1 Fim de consulta notifica o voluntário com a rota de regresso', async ({ page, request }) => {
    const c = await cenario(request, 'missao-em-consulta');
    await entrar(page, contas.carlos);
    await expect(page.getByTestId(`estado-missao-${c.missao_id}`)).toHaveText('Em Consulta');

    expect((await enviarFimConsulta(request, c)).status()).toBe(202);

    await expect(page.getByTestId('notificacao-fim_consulta')).toContainText('A consulta nº 48213 terminou');
    await expect(page.getByTestId('rota-regresso')).toHaveAttribute('href', /google\.com\/maps\/dir/);
    await expect(page.getByTestId(`fim-consulta-${c.missao_id}`)).toBeVisible(); // carimbo registado
});

test('CT-11.2 Notificação chega à App em menos de 3 segundos', async ({ page, request }) => {
    const c = await cenario(request, 'missao-em-consulta');
    await entrar(page, contas.carlos);

    const inicio = Date.now();
    await enviarFimConsulta(request, c);
    await expect(page.getByTestId('notificacao-fim_consulta')).toBeVisible({ timeout: 3000 });
    expect(Date.now() - inicio).toBeLessThan(3000); // RNF-04
});
