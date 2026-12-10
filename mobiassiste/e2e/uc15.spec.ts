import { test, expect } from '@playwright/test';
import { cenario, contas, entrar, preencherPedido, consultaEmDias } from './support/apoio';

/* UC-15 Área do Utente e do Familiar/Cuidador — viewport de telemóvel */

test('CT-15.1 Familiar pede transporte para a utente associada', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.joana);
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: 'Benedita Sousa' }).click();
    await page.getByTestId('pedir-transporte').click();
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '09:45' });
    await page.getByTestId('ver-resumo').click();
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toHaveText('Pendente de Triagem');
    await expect(page.getByTestId('autor-pedido')).toHaveText('Joana Sousa');
    await expect(page.getByTestId('titulo-area')).toContainText('Pedido');
});

test('CT-15.2 Familiar não acede a utente não associado', async ({ page, request }) => {
    const { utentes } = await cenario(request, 'base');
    await entrar(page, contas.joana);
    await expect(page.getByTestId(/^utente-\d+$/)).toHaveCount(1);
    await expect(page.getByText('Gervásio Silva')).toHaveCount(0);

    const resposta = await page.goto(`/utente/u/${utentes['Gervásio Silva']}`);
    expect(resposta!.status()).toBe(403);
});

test('CT-15.3 Familiar atualiza o perfil da utente', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.joana);
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: 'Benedita Sousa' }).click();
    await page.getByTestId('abrir-perfil').click();
    await page.getByTestId('campo-condicionantes').fill('usa andarilho');
    await page.getByTestId('guardar-perfil').click();

    await expect(page.getByTestId('mensagem-sucesso')).toHaveText('Perfil guardado.');
    await page.getByTestId('abrir-perfil').click();
    await expect(page.getByTestId('campo-condicionantes')).toHaveValue('usa andarilho');
});

test('CT-15.4 Utente pede transporte para si', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.benedita);
    await expect(page.getByTestId('titulo-area')).toHaveText('Benedita Sousa');
    await page.getByTestId('pedir-transporte').click();
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '09:45' });
    await page.getByTestId('ver-resumo').click();
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toHaveText('Pendente de Triagem');
    await expect(page.getByTestId('autor-pedido')).toHaveText('Benedita Sousa');
});

test('CT-15.5 Utente vê só os seus pedidos e cancela um', async ({ page, request }) => {
    const c = await cenario(request, 'utente-dois-pedidos');
    await entrar(page, contas.benedita);
    await expect(page.getByTestId(/^pedido-\d+$/)).toHaveCount(2);
    await expect(page.getByTestId(`pedido-${c.pedido_gervasio}`)).toHaveCount(0);

    await page.getByTestId(`pedido-${c.pedido_benedita}`).click();
    await page.getByTestId('cancelar-pedido').click();
    await expect(page.getByTestId('estado-pedido')).toHaveText('Cancelado');
});
