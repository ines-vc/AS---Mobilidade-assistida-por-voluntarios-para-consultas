import { APIRequestContext, Page, expect } from '@playwright/test';
import { createHmac } from 'node:crypto';

/** Repõe a BD e prepara o cenário do caso de teste (rota /_e2e, só em APP_ENV=e2e). */
export async function cenario(request: APIRequestContext, nome = 'base'): Promise<Record<string, any>> {
    const resposta = await request.post(`/_e2e/cenario/${nome}`);
    expect(resposta.ok(), `cenário ${nome}`).toBeTruthy();
    return resposta.json();
}

/** Contas de teste do DemoSeeder (palavra-passe "password"). */
export const contas = {
    tecnico: 'tecnico@mobiassiste.pt',
    operador: 'operador@mobiassiste.pt',
    gestor: 'gestor@mobiassiste.pt',
    carlos: 'voluntario@mobiassiste.pt',
    rui: 'voluntario2@mobiassiste.pt',
    benedita: 'benedita@mobiassiste.pt',
    joana: 'familiar@mobiassiste.pt',
} as const;

export async function entrar(page: Page, email: string): Promise<void> {
    await page.goto('/login');
    await page.getByTestId('campo-email').fill(email);
    await page.getByTestId('campo-password').fill('password');
    await page.getByTestId('entrar').click();
    await page.waitForURL(/\/(portal|voluntario|utente)/);
}

/** Data e hora em Europe/Lisbon, no formato dos campos do formulário. */
export function local(data: Date): { data: string; hora: string } {
    const partes = Object.fromEntries(new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Europe/Lisbon', year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', hourCycle: 'h23',
    }).formatToParts(data).map((p) => [p.type, p.value]));
    return { data: `${partes.year}-${partes.month}-${partes.day}`, hora: `${partes.hour}:${partes.minute}` };
}

/**
 * Consulta daqui a N horas, com a recolha 30 min antes no mesmo dia (BR-07).
 * Se a consulta calhar antes das 00:31, avança 1 h (a antecedência mantém-se do mesmo lado das 24 h).
 */
export function consultaDaquiA(horas: number): { data: string; hora: string; recolha: string } {
    let quando = new Date(Date.now() + horas * 3_600_000);
    if (local(quando).hora < '00:31') quando = new Date(quando.getTime() + 3_600_000);
    const recolha = local(new Date(quando.getTime() - 30 * 60_000)).hora;
    return { ...local(quando), recolha };
}

/** Consulta daqui a N dias, à hora indicada (hora local). */
export function consultaEmDias(dias: number, hora = '10:30'): string {
    return local(new Date(Date.now() + dias * 86_400_000)).data;
}

export interface DadosPedido {
    data: string; hora: string; recolha?: string; numero?: string; // sem recolha: calculada (CR-01)
    recorrente?: { periodicidade: 'semanal' | 'quinzenal' | 'mensal'; ate: string };
}

/** Preenche o formulário de pedido (UC-01), comum ao Portal e à área do utente. */
export async function preencherPedido(page: Page, d: DadosPedido): Promise<void> {
    await page.getByTestId('campo-data').fill(d.data);
    await page.getByTestId('campo-hora').fill(d.hora);
    if (d.recolha) await page.getByTestId('campo-hora-recolha').fill(d.recolha);
    await page.getByTestId('campo-unidade').selectOption({ label: 'Hospital de Aveiro' });
    await page.getByTestId('campo-numero-consulta').fill(d.numero ?? '48213');
    if (d.recorrente) {
        await page.getByTestId('recorrente-sim').check();
        await page.getByTestId('campo-periodicidade').selectOption(d.recorrente.periodicidade);
        await page.getByTestId('campo-data-fim').fill(d.recorrente.ate);
    }
}

/** Assina o corpo do evento B2B como o sistema hospitalar (E5 2.4). */
export function assinar(corpo: string, segredo: string): string {
    return createHmac('sha256', segredo).update(corpo).digest('hex');
}
