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
