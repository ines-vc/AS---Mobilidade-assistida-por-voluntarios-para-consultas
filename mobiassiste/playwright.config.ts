import { defineConfig, devices } from '@playwright/test';

/**
 * Testes de verificação (ADR-002): testes à API (e2e/api) e de ponta a ponta pela interface (e2e/*.spec.ts).
 * O título de cada teste começa pelo ID do caso de teste da SRS: `npx playwright test --grep "CT-05"`.
 *
 * - CI (GitHub Actions): o webServer arranca o Laravel com APP_ENV=e2e (BD própria, database/e2e.sqlite).
 * - Local (Docker): `docker compose run --rm e2e` usa o serviço app-e2e (E2E_BASE_URL).
 */
const baseURL = process.env.E2E_BASE_URL ?? 'http://127.0.0.1:8001';

export default defineConfig({
    testDir: './e2e',
    fullyParallel: false,
    workers: 1, // a BD é partilhada e reposta antes de cada teste
    retries: process.env.CI ? 1 : 0,
    reporter: [['list'], ['html', { open: 'never', outputFolder: 'playwright-report' }]],
    timeout: 30_000,
    use: {
        baseURL,
        locale: 'pt-PT',
        timezoneId: 'Europe/Lisbon',
        trace: 'retain-on-failure',
        screenshot: 'only-on-failure',
    },
    projects: [
        { name: 'api', testMatch: /api\/.*\.spec\.ts/ },
        // Portal (desktop): todas as specs de ponta a ponta que não são da App móvel nem à API (ex.: uc01, cr01)
        { name: 'portal', testMatch: /\.spec\.ts$/, testIgnore: [/api\//, /(uc08|uc11|uc15)\.spec\.ts/], use: { ...devices['Desktop Chrome'] } },
        // App do Voluntário e área do utente: viewport de telemóvel (ADR-004)
        { name: 'movel', testMatch: /(uc08|uc11|uc15)\.spec\.ts/, use: { ...devices['Pixel 7'] } },
    ],
    webServer: process.env.E2E_BASE_URL ? undefined : {
        command: 'touch database/e2e.sqlite && php artisan migrate:fresh --seed --force && php artisan serve --host=127.0.0.1 --port=8001',
        url: `${baseURL}/up`,
        env: { APP_ENV: 'e2e', PHP_CLI_SERVER_WORKERS: '4' },
        reuseExistingServer: !process.env.CI,
        timeout: 120_000,
    },
});
