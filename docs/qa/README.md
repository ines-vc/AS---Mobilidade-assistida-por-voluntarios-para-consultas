# Análise com Lighthouse (Iteração 5)

**Data:** 2026-12-09 · **Ferramenta:** Lighthouse 13.7.0 (modo *Navigation*), Chromium headless da imagem Playwright 1.65.2, perfil limpo (equivalente a janela anónima, sem extensões) · **Aplicação:** local (`docker compose up`, `php artisan serve`), autenticada com as contas de teste · **Perfis de rede/CPU:** os do Lighthouse (*desktop* e *mobile* com *throttling* simulado).

Os resultados são **indicativos**: medições experimentais num só computador, sobre o servidor de desenvolvimento do PHP; a auditoria automática de acessibilidade cobre só parte dos critérios WCAG 2.1 AA.

## Resultados

| Página / estado | Modo | Desempenho | Acessibilidade | Boas práticas | SEO | FCP | LCP | TBT | CLS | Relatório |
|---|---|---|---|---|---|---|---|---|---|---|
| Portal — formulário "Solicitar transporte" (Técnico Social) | Desktop | 100 | 100 | 100 | 91 | 0.2 s | 0.2 s | 0 ms | 0.004 | [HTML](lighthouse-portal-pedido.report.html) |
| App do Voluntário — "As minhas missões" (Rui Almeida) | Telemóvel | 100 | 100 | 100 | 91 | 0.6 s | 0.6 s | 30 ms | 0 | [HTML](lighthouse-app-voluntario.report.html) |
| Área do Utente — pedidos da Benedita (familiar Joana) | Telemóvel | 100 | 100 | 100 | 91 | 0.6 s | 0.6 s | 0 ms | 0 | [HTML](lighthouse-area-utente.report.html) |

(FCP: *First Contentful Paint*; LCP: *Largest Contentful Paint*; TBT: *Total Blocking Time*; CLS: *Cumulative Layout Shift*.)

## Relação com os RNF da SRS

| RNF | O que o Lighthouse indica | Leitura |
|---|---|---|
| RNF-02 (páginas e formulários < 2 s) | LCP entre 0,2 s (*desktop*) e 0,6 s (telemóvel com rede simulada) | Cumprido no ambiente de teste, com margem; a confirmar com o servidor de produção e dados reais. O tempo de submissão é verificado pelo CT-01.2 (Playwright). |
| RNF-03 (≤ 3 toques; usabilidade da App) | Acessibilidade 100 na App do Voluntário e na área do utente (alvos de toque, contraste, nomes acessíveis) | Suporta o RNF-03, mas a contagem de toques é verificada pelo CT-08.2, não pelo Lighthouse. |
| Restrição 4.3 (WCAG 2.1 AA, acessibilidade sénior) | Acessibilidade 100 nas três páginas | Sem falhas detetáveis automaticamente; falta a verificação manual (leitor de ecrã, navegação só por teclado, zoom a 200 %). |
| RNF-05 (segurança) | Boas práticas 100 (sem erros na consola, sem bibliotecas vulneráveis detetadas) | Indicativo; o HTTPS não é avaliado no ambiente local. |

## Melhorias identificadas

1. **Cache dos recursos estáticos** (*Use efficient cache lifetimes*): o servidor de desenvolvimento não envia `Cache-Control` para `/build/*`. Em produção, o servidor web deve servir os ficheiros versionados do Vite com cache longa (`immutable`).
2. **Pedidos que bloqueiam a renderização** (*Render-blocking requests*): o CSS do Tailwind é carregado no `<head>`. O impacto é pequeno (um ficheiro de ~40 kB); possível *inline* do CSS crítico se o LCP piorar com dados reais.
3. **Latência do documento** (*Document request latency*): resposta do `php artisan serve` sem compressão. Em produção, ativar compressão (gzip/brotli) no servidor web.
4. **Meta description em falta** (SEO 91): irrelevante para páginas autenticadas; pode ser acrescentada à página inicial e ao login.
5. **Fora do alcance do Lighthouse:** verificar manualmente a acessibilidade com leitor de ecrã e com zoom, e repetir as medições com o polling da App (ADR-006) ativo durante mais tempo (modo *Timespan*).
