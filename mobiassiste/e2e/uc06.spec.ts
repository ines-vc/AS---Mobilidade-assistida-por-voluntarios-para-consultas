import { test, expect } from '@playwright/test';
import { cenario, contas, entrar } from './support/apoio';

/* UC-06 Gerir Disponibilidade da Frota de Parceiros — Portal do Gestor */

test('CT-06.1 Disponibilidade da carrinha fica no calendário', async ({ page, request }) => {
    await cenario(request, 'base');
    await entrar(page, contas.gestor);
    await page.getByTestId('nav-frota').click();

    const carrinha = page.getByTestId('viatura-AA-11-22');
    await expect(carrinha).toContainText('Câmara Municipal de Aveiro');
    await carrinha.getByTestId('disp-data').fill('2027-01-15');
    await carrinha.getByTestId('disp-inicio').fill('08:00');
    await carrinha.getByTestId('disp-fim').fill('18:00');
    await carrinha.getByTestId('definir-disponibilidade').click();

    await expect(page.getByTestId('mensagem-sucesso')).toHaveText('Disponibilidade registada: AA-11-22, 15/01/2027 08:00–18:00.');
    await expect(page.getByTestId('calendario-AA-11-22')).toContainText('15/01/2027 08:00–18:00 — Disponível');
});

test('CT-06.2 Manutenção torna a carrinha indisponível nesse dia', async ({ page, request }) => {
    await cenario(request, 'frota-disponivel-15-jan');
    await entrar(page, contas.gestor);
    await page.goto('/portal/frota');
    const carrinha = page.getByTestId('viatura-AA-11-22');
    await carrinha.getByTestId('bloq-data').fill('2027-01-15');
    await carrinha.getByTestId('bloq-motivo').fill('revisão anual');
    await carrinha.getByTestId('bloquear-manutencao').click();

    await expect(page.getByTestId('calendario-AA-11-22')).toContainText('15/01/2027 (dia inteiro) — Em manutenção');
    await page.getByTestId('verificar-data').fill('2027-01-15');
    await page.getByTestId('verificar-hora').fill('10:30');
    await page.getByTestId('verificar').click();
    await expect(page.getByTestId('verificacao-AA-11-22')).toHaveText('Em manutenção');
});

test('CT-06.3 Disponibilidade sobreposta é recusada com o conflito', async ({ page, request }) => {
    await cenario(request, 'frota-disponivel-15-jan');
    await entrar(page, contas.gestor);
    await page.goto('/portal/frota');
    const carrinha = page.getByTestId('viatura-AA-11-22');
    await carrinha.getByTestId('disp-data').fill('2027-01-15');
    await carrinha.getByTestId('disp-inicio').fill('12:00');
    await carrinha.getByTestId('disp-fim').fill('20:00');
    await carrinha.getByTestId('definir-disponibilidade').click();

    await expect(page.getByTestId('erros')).toContainText('Conflito de horários com a disponibilidade 15/01/2027 08:00–18:00.');
    await expect(page.getByTestId('calendario-AA-11-22').locator('li')).toHaveCount(1);
});
