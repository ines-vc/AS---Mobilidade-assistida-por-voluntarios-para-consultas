import { test, expect } from '@playwright/test';
import { cenario, contas, entrar, preencherPedido, consultaEmDias } from './support/apoio';

/*
| CR-01 Agendamento recorrente e cálculo automático da recolha (docs/cr/CR-01.md) — changes cr-01-hora-recolha e
| cr-01-calculo-recolha. A Benedita mora a 0,7 km do Hospital de Aveiro: 5 min de viagem + 15 min de margem.
*/

async function abrirPedidoDe(page, utente: string) {
    await page.goto('/portal/utentes');
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: utente }).getByRole('link', { name: 'Solicitar transporte' }).click();
}

test('CT-01.11 Hora de recolha calculada automaticamente', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await expect(page.getByTestId('ajuda-recolha')).toContainText('Calculada automaticamente');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30' });
    await page.getByTestId('ver-resumo').click();
    await expect(page.getByTestId('resumo-hora-recolha')).toHaveText('10:10');
    await expect(page.getByTestId('resumo-origem-recolha')).toContainText('0,7 km, 5 min de viagem + 15 min de margem');
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('hora-recolha-pedido')).toHaveText('10:10');
    await expect(page.getByTestId('origem-recolha')).toHaveText('calculada automaticamente');
});

test('CT-01.6 Recolha às 09:45 fica registada', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '09:45' });
    await page.getByTestId('ver-resumo').click();
    await expect(page.getByTestId('resumo-hora-recolha')).toHaveText('09:45');
    await expect(page.getByTestId('resumo-origem-recolha')).toContainText('antecipada (a calculada era 10:10)');
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('hora-recolha-pedido')).toHaveText('09:45');
    await expect(page.getByTestId('origem-recolha')).toHaveText('antecipada pelo requerente');
});

test('CT-01.7 Recolha depois da consulta é recusada', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Benedita Sousa');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '11:00' });
    await page.getByTestId('ver-resumo').click();

    await expect(page.getByTestId('erro-hora_recolha')).toHaveText('A hora de recolha não pode ser depois das 10:10 (hora calculada para chegar 15 min antes da consulta).');
    await expect(page.getByTestId('confirmar-pedido')).toHaveCount(0);
});

test('CT-01.12 Morada sem localização fica sob validação da IPSS', async ({ page, request }) => {
    await cenario(request, 'utente-sem-localizacao');
    await entrar(page, contas.tecnico);
    await abrirPedidoDe(page, 'Albano Rocha');
    await expect(page.getByTestId('ajuda-recolha')).toContainText('não tem localização');
    await preencherPedido(page, { data: consultaEmDias(5), hora: '10:30', recolha: '09:45' });
    await page.getByTestId('ver-resumo').click();
    await expect(page.getByTestId('resumo-origem-recolha')).toContainText('fica sob validação da IPSS');
    await page.getByTestId('confirmar-pedido').click();

    await expect(page.getByTestId('estado-pedido')).toHaveText('Sob Validação da IPSS');
    await expect(page.getByTestId('motivo-validacao')).toHaveText('Recolha sem cálculo automático (morada sem localização)');
    await expect(page.getByTestId('hora-recolha-pedido')).toHaveText('09:45');
});

test('CT-04.3 Cancelar esta e as seguintes de uma série', async ({ page, request }) => {
    const { serie } = await cenario(request, 'serie-semanal');
    await entrar(page, contas.tecnico);
    await page.goto(`/portal/pedidos/${serie[1]}`); // 11/01/2027
    await page.getByTestId('campo-motivo').fill('fim do tratamento');
    await page.getByTestId('ambito-seguintes').check();
    await page.getByTestId('cancelar-pedido').click();

    await expect(page.getByTestId('mensagem-sucesso')).toHaveText('Cancelados 3 pedidos da série (este e os seguintes).');
    await page.getByRole('link', { name: /Ver histórico/ }).click();
    await expect(page.getByTestId(`estado-${serie[0]}`)).toHaveText('Pendente de Triagem');
    for (const id of serie.slice(1)) await expect(page.getByTestId(`estado-${id}`)).toHaveText('Cancelado');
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
