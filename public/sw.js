const CACHE = 'fincaraiz-v2';
const STATIC = [
    '/',
    '/propiedades',
    '/css/style.css',
    '/js/app.js',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

// Instalación: guarda recursos estáticos
self.addEventListener('install', e => {
    e.waitUntil(
        caches.open(CACHE).then(c => c.addAll(STATIC))
    );
    self.skipWaiting();
});

// Activación: elimina cachés viejas
self.addEventListener('activate', e => {
    e.waitUntil(
        caches.keys().then(keys =>
            Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// Fetch: red primero para APIs, caché primero para estáticos
self.addEventListener('fetch', e => {
    const url = new URL(e.request.url);

    // Las APIs siempre van a la red (datos en tiempo real)
    if (url.pathname.startsWith('/api/')) {
        e.respondWith(fetch(e.request));
        return;
    }

    // Recursos estáticos: caché primero
    e.respondWith(
        caches.match(e.request).then(cached => {
            return cached || fetch(e.request).then(resp => {
                const clone = resp.clone();
                caches.open(CACHE).then(c => c.put(e.request, clone));
                return resp;
            });
        })
    );
});
