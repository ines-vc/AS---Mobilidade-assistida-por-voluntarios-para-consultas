import { test, expect } from '@playwright/test';
import { cenario, contas, entrar } from './support/apoio';

/* UC-08 Realizar Missão de Transporte — App do Voluntário (viewport de telemóvel) */

test('CT-08.1 Missão concluída credita 2h15', async ({ page, request }) => {
    // Missão "Em Regresso" com check-in de recolha há 2h10 (BR-04: tempo da recolha à conclusão)
    const { missao_id } = await cenario(request, 'missao-em-regresso');
    await entrar(page, contas.carlos);
    await expect(page.getByTestId('saldo-banco-tempo')).toHaveText('0h00');

    await page.getByTestId(`concluir-missao-${missao_id}`).click();

    await expect(page.getByTestId(`missao-${missao_id}`)).toHaveCount(0);
    await expect(page.getByTestId('saldo-banco-tempo')).toHaveText('2h15');
});

test('CT-08.2 Aceitação em no máximo 3 toques', async ({ page, request }) => {
    const { missao_id } = await cenario(request, 'missao-atribuida');
    await entrar(page, contas.carlos);
    await expect(page.getByTestId('notificacao-missao_atribuida')).toContainText('Nova missão atribuída');

    let toques = 0;
    await page.getByTestId(`aceitar-missao-${missao_id}`).tap(); toques++;

    await expect(page.getByTestId(`estado-missao-${missao_id}`)).toHaveText('Aceite');
    expect(toques).toBeLessThanOrEqual(3); // RNF-03
});

test('UC-08 Fluxo completo da missão na App', async ({ page, request }) => {
    const { missao_id } = await cenario(request, 'missao-atribuida');
    await entrar(page, contas.carlos);
    for (const [acao, estado] of [['aceitar', 'Aceite'], ['recolha', 'Em Recolha'], ['chegada', 'Em Consulta'], ['regresso', 'Em Regresso']]) {
        await page.getByTestId(`${acao}-missao-${missao_id}`).tap();
        await expect(page.getByTestId(`estado-missao-${missao_id}`)).toHaveText(estado);
    }
    await page.getByTestId(`concluir-missao-${missao_id}`).tap();
    await expect(page.getByTestId('missoes-vazio')).toBeVisible();
});
