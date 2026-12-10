import { test, expect } from '@playwright/test';
import { cenario, contas, entrar } from './support/apoio';

/* UC-05 Calcular e Atribuir Frota/Voluntário — Portal do Gestor (CT-05.2 em api/uc05.api.spec.ts) */

test('CT-05.1 Atribuição ao voluntário mais próximo', async ({ page, request }) => {
    const { pedido_id } = await cenario(request, 'matching-benedita');
    await entrar(page, contas.gestor);
    await page.goto('/portal/matching');
    await page.getByTestId('executar-matching').click();

    const resultado = page.getByTestId(`resultado-${pedido_id}`);
    await expect(resultado).toContainText('atribuído a Carlos Mendes');
    await expect(resultado).toContainText('3,0 km');

    await page.goto(`/portal/pedidos/${pedido_id}`);
    await expect(page.getByTestId('estado-pedido')).toHaveText('Atribuído');
    await page.getByTestId('sair').click();
    await entrar(page, contas.carlos);
    await expect(page.getByTestId('notificacao-missao_atribuida').first()).toContainText('Benedita Sousa');
});

test('CT-05.3 Mobilidade severa não vai em veículo próprio', async ({ page, request }) => {
    const { pedido_id } = await cenario(request, 'matching-severa-sem-adaptada');
    await entrar(page, contas.gestor);
    await page.goto('/portal/matching');
    await page.getByTestId('executar-matching').click();

    await expect(page.getByTestId(`resultado-${pedido_id}`)).toContainText('não atribuído');
    await page.goto(`/portal/pedidos/${pedido_id}`);
    await expect(page.getByTestId('estado-pedido')).toHaveText('Pendente de Triagem');
    await expect(page.getByTestId('voluntario-pedido')).toHaveText('—');
});
