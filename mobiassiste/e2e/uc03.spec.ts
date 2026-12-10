import { test, expect } from '@playwright/test';
import { cenario, contas, entrar } from './support/apoio';

/* UC-03 Consultar Histórico e Estado de Pedidos — Portal.
   Dados do DemoSeeder: a Maria Ferreira tem 1 "Pendente", 1 "Atribuído" (Rui Almeida) e 3 "Concluídos". */

async function abrirHistorico(page, utente: string) {
    await page.goto('/portal/utentes');
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: utente }).getByRole('link', { name: 'Histórico e Pedidos' }).click();
}

test.beforeEach(async ({ request, page }) => {
    await cenario(request, 'base');
    await entrar(page, contas.tecnico);
});

test('CT-03.1 Histórico lista os 5 pedidos e mostra o detalhe', async ({ page }) => {
    await abrirHistorico(page, 'Maria Ferreira');
    const pedidos = page.getByTestId(/^pedido-\d+$/);
    await expect(pedidos).toHaveCount(5);
    await expect(pedidos.filter({ hasText: 'Pendente de Triagem' })).toHaveCount(1);
    await expect(pedidos.filter({ hasText: 'Atribuído' })).toHaveCount(1);
    await expect(pedidos.filter({ hasText: 'Concluído' })).toHaveCount(3);

    await pedidos.filter({ hasText: 'Atribuído' }).click();
    await expect(page.getByTestId('estado-pedido')).toHaveText('Atribuído');
    await expect(page.getByTestId('voluntario-pedido')).toHaveText('Rui Almeida');
    await expect(page.getByTestId('horario-pedido')).toHaveText(/\d{2}\/\d{2}\/\d{4} 14:00/);
});

test('CT-03.2 Filtrar por Concluído lista 3 pedidos', async ({ page }) => {
    await abrirHistorico(page, 'Maria Ferreira');
    await page.getByTestId('campo-filtro-estado').selectOption('Concluído');
    await page.getByTestId('aplicar-filtro').click();

    const pedidos = page.getByTestId(/^pedido-\d+$/);
    await expect(pedidos).toHaveCount(3);
    await expect(pedidos.filter({ hasText: 'Concluído' })).toHaveCount(3);
});

test('CT-03.3 Utente sem pedidos vê a mensagem', async ({ page }) => {
    await abrirHistorico(page, 'Gervásio Silva');
    await expect(page.getByTestId('pedidos-vazio')).toHaveText('Não existem pedidos registados');
});
