// Service worker mínimo da App do Voluntário (ADR-004). Por agora só passa os pedidos à rede;
// cache offline e Web Push (ADR-006) entram em incrementos seguintes.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));
self.addEventListener('fetch', () => {});
