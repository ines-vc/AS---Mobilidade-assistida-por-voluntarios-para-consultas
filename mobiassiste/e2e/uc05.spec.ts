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

test('CT-05.4 Mobilidade severa vai na carrinha adaptada a 8 km e não no carro a 1 km', async ({ page, request }) => {
    const { pedido_id } = await cenario(request, 'matching-severa-com-adaptada');
    await entrar(page, contas.gestor);
    await page.goto('/portal/matching');
    await page.getByTestId('executar-matching').click();

    const resultado = page.getByTestId(`resultado-${pedido_id}`);
    await expect(resultado).toContainText('atribuído a Carrinha adaptada AA-11-22 (Câmara Municipal de Aveiro)');
    await expect(resultado).toContainText('8,0 km');
    await expect(resultado).not.toContainText('Carlos Mendes');

    await page.goto(`/portal/pedidos/${pedido_id}`);
    await expect(page.getByTestId('estado-pedido')).toHaveText('Atribuído');
    await expect(page.getByTestId('voluntario-pedido')).toHaveText('Carrinha adaptada AA-11-22 (Câmara Municipal de Aveiro)');
});

test('CT-05.5 Dois pedidos sobrepostos e uma só carrinha', async ({ page, request }) => {
    const { primeiro, segundo } = await cenario(request, 'dois-pedidos-severos-uma-carrinha');
    await entrar(page, contas.gestor);
    await page.goto('/portal/matching');
    await page.getByTestId('executar-matching').click();

    await expect(page.getByTestId(`resultado-${primeiro}`)).toContainText('atribuído a Carrinha adaptada AA-11-22');
    await expect(page.getByTestId(`resultado-${segundo}`)).toContainText('não atribuído');
    await expect(page.getByTestId(`resultado-${segundo}`)).toContainText('Sem viatura adaptada disponível');
});
