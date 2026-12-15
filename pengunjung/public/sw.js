// Service Worker TSTH2 PWA
const CACHE_NAME = 'tsth2-cache-v4';
const STATIC_ASSETS = [
    '/manifest.json',
    '/assets/logo.png',
    '/assets/icon-192.png',
    '/assets/icon-512.png',
    '/assets/icon-maskable-192.png',
    '/assets/icon-maskable-512.png',
    '/assets/apple-touch-icon.png',
    '/css/index.css',
    '/css/landing.css'
];

// Install Event
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                return Promise.allSettled(
                    STATIC_ASSETS.map(url =>
                        cache.add(url).catch(err => {
                            console.warn('Gagal caching aset:', url, err);
                        })
                    )
                );
            })
            .then(() => self.skipWaiting())
    );
});

// Activate Event
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.filter(name => name !== CACHE_NAME)
                    .map(name => caches.delete(name))
            );
        }).then(() => self.clients.claim())
    );
});

// Fetch Event
self.addEventListener('fetch', event => {
    // Hanya tangani GET
    if (event.request.method !== 'GET') return;

    const url = new URL(event.request.url);
    const acceptHeader = event.request.headers.get('accept') || '';

    // Endpoint dinamis / JSON / notifikasi / CSRF / poll tidak boleh di-cache SW
    if (
        url.pathname.startsWith('/notifications') ||
        url.pathname.startsWith('/csrf-token') ||
        url.pathname.startsWith('/api/') ||
        url.searchParams.has('bg') ||
        url.searchParams.has('_ts') ||
        acceptHeader.includes('application/json') ||
        event.request.headers.get('X-Background-Poll') ||
        event.request.headers.get('X-Requested-With') === 'XMLHttpRequest'
    ) {
        return;
    }

    // Request HTML selalu Network-Only / Network-First agar data & sesi SSR tidak basi
    if (acceptHeader.includes('text/html')) {
        return;
    }

    // Hanya cache aset statis murni
    const isStaticAsset = /\.(css|js|png|jpg|jpeg|gif|svg|webp|ico|woff2?|ttf)(\?.*)?$/i.test(url.pathname) && url.pathname !== '/sw.js';
    if (!isStaticAsset) {
        return;
    }

    event.respondWith(
        caches.match(event.request).then(response => {
            return response || fetch(event.request).then(fetchResponse => {
                if (fetchResponse && fetchResponse.status === 200 && (event.request.url.startsWith(self.location.origin) || event.request.url.includes('fonts.bunny.net'))) {
                    const responseClone = fetchResponse.clone();
                    caches.open(CACHE_NAME).then(cache => {
                        cache.put(event.request, responseClone);
                    });
                }
                return fetchResponse;
            }).catch(() => null);
        })
    );
});
