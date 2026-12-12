import { test, expect } from '@playwright/test';
import { cenario, contas, entrar, preencherPedido, consultaDaquiA, consultaEmDias } from './support/apoio';

/* UC-01 Solicitar Transporte Assistido — Portal (CT-01.6 e CT-01.7 estão em cr01.spec.ts) */

async function abrirPedidoDe(page, utente: string) {
    await page.goto('/portal/utentes');
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: utente }).getByRole('link', { name: 'Solicitar transporte' }).click();
}

test.beforeEach(async ({ request }) => { await cenario(request, 'base'); });

test('CT-01.1 Agendamento válido fica Pendente de Triagem', async ({ page }) => {
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', numero: '48213' });
    await page.getByTestId('ver-resumo').click();

    await expect(page.getByTestId('resumo-pedido')).toContainText('Benedita Sousa');
    await expect(page.getByTestId('resumo-pedido')).toContainText('Hospital de Aveiro');
    await expect(page.getByTestId('resumo-pedido')).toContainText('48213');
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('confirmacao-pedido')).toContainText('Pedido registado com sucesso');
    await expect(page.getByTestId('estado-pedido')).toHaveText('Pendente de Triagem');
    await expect(page.getByTestId('hora-recolha-pedido')).toHaveText('10:10'); // CR-01: calculada (0,7 km)
    await expect(page.getByTestId('origem-recolha')).toHaveText('calculada automaticamente');
});

test('CT-01.2 Confirmação em menos de 2 segundos', async ({ page }) => {
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '09:45' });
    await page.getByTestId('ver-resumo').click();

    const inicio = Date.now();
    await page.getByTestId('confirmar-pedido').click();
    await expect(page.getByTestId('confirmacao-pedido')).toBeVisible();
    expect(Date.now() - inicio).toBeLessThan(2000); // RNF-02
});

test('CT-01.3 Operador regista pedido em nome da utente', async ({ page }) => {
    await entrar(page, contas.operador);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '09:45' });
    await page.getByTestId('ver-resumo').click();
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toHaveText('Pendente de Triagem');
    await expect(page.getByTestId('detalhe-pedido')).toContainText('Benedita Sousa');
    await expect(page.getByTestId('canal-pedido')).toHaveText('Assistido (telefone)');
    await expect(page.getByTestId('autor-pedido')).toContainText('Paulo Matos');
});

test('CT-01.4 Consulta daqui a 10 horas fica Sob Validação da IPSS', async ({ page }) => {
    const c = consultaDaquiA(10);
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: c.data, hora: c.hora, recolha: c.recolha });
    await page.getByTestId('ver-resumo').click();
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toHaveText('Sob Validação da IPSS');
    await expect(page.getByTestId('alerta-validacao-urgente')).toContainText('Validação manual urgente');
});

test('CT-01.5 Consulta daqui a 25 horas fica Pendente de Triagem', async ({ page }) => {
    const c = consultaDaquiA(25);
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: c.data, hora: c.hora, recolha: c.recolha });
    await page.getByTestId('ver-resumo').click();
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toHaveText('Pendente de Triagem');
    await expect(page.getByTestId('alerta-validacao-urgente')).toHaveCount(0);
});

test('CT-01.8 Recorrência semanal cria 4 pedidos', async ({ page }) => {
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: '2027-01-04', hora: '10:30', recorrente: { periodicidade: 'semanal', ate: '2027-01-25' } });
    await page.getByTestId('ver-resumo').click();
    await expect(page.getByTestId('total-ocorrencias')).toHaveText('4');
    await expect(page.getByTestId('resumo-ocorrencias')).toContainText('04/01/2027 10:30');
    await expect(page.getByTestId('resumo-ocorrencias')).toContainText('25/01/2027 10:30 (recolha 10:10)'); // CR-01: calculada em cada ocorrência
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('serie-pedido')).toHaveText('Semanal até 25/01/2027 (4 pedidos)');
    await page.getByRole('link', { name: /Ver histórico/ }).click();
    await expect(page.getByTestId(/^pedido-\d+$/)).toHaveCount(4);
    for (const dia of ['04/01/2027', '11/01/2027', '18/01/2027', '25/01/2027']) {
        await expect(page.getByTestId('lista-pedidos')).toContainText(`${dia} 10:30`);
    }
});

test('CT-01.9 Recorrência mensal cria 6 pedidos', async ({ page }) => {
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: '2027-01-15', hora: '10:30', recolha: '09:45', recorrente: { periodicidade: 'mensal', ate: '2027-06-15' } });
    await page.getByTestId('ver-resumo').click();
    await expect(page.getByTestId('total-ocorrencias')).toHaveText('6');
    await page.getByTestId('confirmar-pedido').click();

    await page.getByRole('link', { name: /Ver histórico/ }).click();
    await expect(page.getByTestId(/^pedido-\d+$/)).toHaveCount(6);
    for (const mes of ['01', '02', '03', '04', '05', '06']) {
        await expect(page.getByTestId('lista-pedidos')).toContainText(`15/${mes}/2027 10:30`);
    }
});

test('CT-01.10 Data-limite anterior à primeira consulta é recusada', async ({ page }) => {
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: '2027-01-04', hora: '10:30', recolha: '09:45', recorrente: { periodicidade: 'quinzenal', ate: '2026-12-28' } });
    await page.getByTestId('ver-resumo').click();

    await expect(page.getByTestId('erro-data_fim')).toHaveText('A data-limite tem de ser igual ou posterior à primeira consulta.');
    await expect(page.getByTestId('confirmar-pedido')).toHaveCount(0);
});
