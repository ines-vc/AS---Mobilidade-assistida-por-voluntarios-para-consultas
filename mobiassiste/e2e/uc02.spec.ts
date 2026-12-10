import { test, expect } from '@playwright/test';
import { cenario, contas, entrar } from './support/apoio';

/* UC-02 Gerir Perfil do Utente e Mobilidade — Portal */

async function abrirPerfil(page, utente: string) {
    await page.goto('/portal/utentes');
    await page.getByTestId(/^utente-\d+$/).filter({ hasText: utente }).getByRole('link', { name: 'Perfil' }).click();
}

test.beforeEach(async ({ request, page }) => {
    await cenario(request, 'base');
    await entrar(page, contas.tecnico);
});

test('CT-02.1 Alteração do grau de mobilidade fica guardada', async ({ page }) => {
    await abrirPerfil(page, 'Gervásio Silva');
    await expect(page.getByTestId('perfil-grau')).toHaveText('Moderada');
    await page.getByTestId('editar-perfil').click();
    await page.getByTestId('campo-grau').selectOption('severa');
    await page.getByTestId('campo-condicionantes').fill('cadeira de rodas não dobrável, requer rampa');
    await page.getByTestId('guardar-perfil').click();

    // Próxima consulta do perfil
    await abrirPerfil(page, 'Gervásio Silva');
    await expect(page.getByTestId('perfil-grau')).toHaveText('Severa');
    await expect(page.getByTestId('perfil-condicionantes')).toHaveText('cadeira de rodas não dobrável, requer rampa');
});

test('CT-02.2 Cancelar mantém os dados anteriores', async ({ page }) => {
    await abrirPerfil(page, 'Gervásio Silva');
    await page.getByTestId('editar-perfil').click();
    await page.getByTestId('campo-grau').selectOption('severa');
    await page.getByTestId('cancelar-perfil').click();

    await expect(page.getByTestId('perfil-grau')).toHaveText('Moderada');
    await expect(page.getByTestId('perfil-condicionantes')).toHaveText('Usa canadianas');
});

test('CT-02.3 Morada de recolha em falta não é guardada', async ({ page }) => {
    await abrirPerfil(page, 'Gervásio Silva');
    const morada = await page.getByTestId('perfil-morada').textContent();
    await page.getByTestId('editar-perfil').click();
    await page.getByTestId('campo-morada').fill('');
    await page.getByTestId('campo-morada').evaluate((el: HTMLInputElement) => el.removeAttribute('required'));
    await page.getByTestId('guardar-perfil').click();

    await expect(page.getByTestId('erro-morada_recolha')).toHaveText('A morada de recolha é obrigatória.');
    await abrirPerfil(page, 'Gervásio Silva');
    await expect(page.getByTestId('perfil-morada')).toHaveText(morada!);
});
