import { test, expect } from '@playwright/test';
import { cenario, contas, entrar, preencherPedido, consultaEmDias } from './support/apoio';

/* CR-01 Hora de recolha (docs/cr/CR-01.md) — change cr-01-hora-recolha: CT-01.6, CT-01.7 e CT-04.2 alterado */

async function abrirPedidoDe(page, utente: string) {
    await page.goto('/portal/utentes');
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: utente }).getByRole('link', { name: 'Solicitar transporte' }).click();
}

test('CT-01.6 Recolha às 09:45 fica registada', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '09:45' });
    await page.getByTestId('ver-resumo').click();
    await expect(page.getByTestId('resumo-hora-recolha')).toHaveText('09:45');
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('hora-recolha-pedido')).toHaveText('09:45');
});

test('CT-01.7 Recolha depois da consulta é recusada', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '11:00' });
    await page.getByTestId('ver-resumo').click();

    await expect(page.getByTestId('erro-hora_recolha')).toHaveText('A hora de recolha tem de ser anterior à hora da consulta.');
    await expect(page.getByTestId('confirmar-pedido')).toHaveCount(0);
});

test('CT-04.2 Cancelamento a 1 hora da viagem é tardio', async ({ page, request }) => {
    const { pedido_id } = await cenario(request, 'cancelamento-tardio-recolha');
    await entrar(page, contas.tecnico);
    await page.goto(`/portal/pedidos/${pedido_id}`);
    await page.getByTestId('cancelar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toContainText('Cancelado');
    await expect(page.getByTestId('cancelamento-tardio')).toHaveText('cancelamento tardio');

    // Gestor da IPSS e voluntário notificados de imediato
    await page.getByTestId('sair').click();
    await entrar(page, contas.gestor);
    await page.goto('/portal/notificacoes');
    await expect(page.getByTestId('notificacao-cancelamento_tardio')).toContainText(`#${pedido_id}`);
    await page.getByTestId('sair').click();
    await entrar(page, contas.carlos);
    await expect(page.getByTestId('notificacao-missao_cancelada_tardia')).toBeVisible();
});
