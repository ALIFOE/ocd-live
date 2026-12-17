/*
 * Église Baptiste SHALOM — service worker minimal.
 * Statiques (CSS, JS, polices, images du thème) : cache d'abord, pour économiser les données mobiles.
 * Pages et API : toujours le réseau (disponibilités et statuts doivent être exacts).
 */
const CACHE = 'shalom-static-v1';

self.addEventListener('install', (event) => self.skipWaiting());

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    const isStatic = url.origin === location.origin
        && /^\/(assets|css|js|images)\//.test(url.pathname);

    if (!isStatic) return; // réseau direct

    event.respondWith(
        caches.open(CACHE).then((cache) =>
            cache.match(req).then((hit) => {
                const network = fetch(req).then((res) => {
                    if (res.ok) cache.put(req, res.clone());
                    return res;
                }).catch(() => hit);
                return hit || network;
            })
        )
    );
});
