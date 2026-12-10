import { test, expect } from '@playwright/test';
import { cenario, contas, entrar } from './support/apoio';

/* UC-04 Cancelar Pedido de Transporte — Portal (CT-04.2, alterado pelo CR-01, está em cr01.spec.ts) */

test.beforeEach(async ({ request }) => { await cenario(request, 'base'); });

test('CT-04.1 Cancelamento liberta o voluntário', async ({ page }) => {
    // Pedido "Atribuído" da Maria Ferreira ao Rui Almeida, com viagem daqui a 6 dias (DemoSeeder)
    await entrar(page, contas.tecnico);
    await page.goto('/portal/utentes');
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: 'Maria Ferreira' }).getByRole('link', { name: 'Histórico e Pedidos' }).click();
    await page.getByTestId(/^pedido-\d+$/).filter({ hasText: 'Atribuído' }).click();

    await page.getByTestId('campo-motivo').fill('consulta desmarcada');
    await page.getByTestId('cancelar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toHaveText('Cancelado');
    await expect(page.getByTestId('cancelamento-tardio')).toHaveCount(0);
    await expect(page.getByTestId('voluntario-pedido')).toHaveText('—'); // voluntário libertado

    // O voluntário é notificado
    await page.getByTestId('sair').click();
    await entrar(page, contas.rui);
    await expect(page.getByTestId('notificacao-missao_cancelada')).toContainText('consulta desmarcada');
    await expect(page.getByTestId('missoes-vazio')).toBeVisible();
});
