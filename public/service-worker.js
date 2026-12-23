const cacheName = 'sf2-offline-v1';
const offlinePage = new URL('offline.html', self.registration.scope).href;

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(cacheName).then((cache) =>
        cache.add(new Request(offlinePage, { cache: 'reload', credentials: 'omit', redirect: 'error' }))
    ));
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const names = await caches.keys();
        await Promise.all(names
            .filter((name) => name.startsWith('sf2-offline-') && name !== cacheName)
            .map((name) => caches.delete(name)));
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET' || request.mode !== 'navigate'
        || !request.url.startsWith(self.registration.scope)) {
        return;
    }

    event.respondWith(fetch(request).catch(async () => {
        const cache = await caches.open(cacheName);

        return (await cache.match(offlinePage)) ?? Response.error();
    }));
});
