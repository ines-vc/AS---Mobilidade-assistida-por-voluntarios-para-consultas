import { test, expect } from '@playwright/test';
import { cenario, contas, entrar } from './support/apoio';

/* UC-05.S3 (E1) e UC-07.S1 Reencaminhar pedido para operador de recurso — Portal */

test('CT-05.8 Sem rede e recolha daqui a 1h30, o pedido segue para o operador', async ({ page, request }) => {
    const { pedido_id } = await cenario(request, 'sem-voluntarios-recolha-1h30');
    await entrar(page, contas.gestor);
    await page.goto('/portal/matching');
    await page.getByTestId('executar-matching').click();

    await expect(page.getByTestId(`resultado-${pedido_id}`)).toContainText('reencaminhado para Táxis Aveiro (operador de recurso)');
});

test('CT-05.9 Sem rede e recolha daqui a 2 dias, o pedido fica pendente', async ({ page, request }) => {
    const { pedido_id } = await cenario(request, 'sem-voluntarios-recolha-2-dias');
    await entrar(page, contas.gestor);
    await page.goto('/portal/matching');
    await page.getByTestId('executar-matching').click();

    await expect(page.getByTestId(`resultado-${pedido_id}`)).toContainText('não atribuído');
    await page.goto(`/portal/pedidos/${pedido_id}`);
    await expect(page.getByTestId('estado-pedido')).toHaveText('Pendente de Triagem');
});

test('CT-07.1 Operador aceita: pedido atribuído com motorista, referência e tarifa', async ({ page, request }) => {
    const { pedido_id } = await cenario(request, 'sem-voluntarios-recolha-1h30');
    await entrar(page, contas.gestor);
    await page.goto('/portal/matching');
    await page.getByTestId('executar-matching').click();
    await page.getByTestId('sair').click();

    // O técnico que fez o pedido é notificado e vê o operador no detalhe
    await entrar(page, contas.tecnico);
    await page.goto('/portal/notificacoes');
    await expect(page.getByTestId('notificacao-pedido_reencaminhado')).toContainText('Táxis Aveiro');
    await page.goto(`/portal/pedidos/${pedido_id}`);
    await expect(page.getByTestId('estado-pedido')).toHaveText('Atribuído');
    await expect(page.getByTestId('voluntario-pedido')).toHaveText('Táxis Aveiro — motorista António Pereira (TX-00-01)');
    await expect(page.getByTestId('servico-recurso')).toHaveText(`TX-${String(pedido_id).padStart(6, '0')} · tarifa 15,00 €`);
});
