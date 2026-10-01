// Admin PWA service worker.
// Minimal: lets the admin panel be installable as a standalone app.
// No aggressive caching — always fetches fresh from the network so
// admin data/auth state is never stale.

const VERSION = 'tf-admin-v1';

self.addEventListener('install', (event) => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== VERSION).map((k) => caches.delete(k)))
        ).then(() => self.clients.claim())
    );
});

// Network-first for everything. If the network fails (offline) and we
// previously saw the request, hand back the cached copy; otherwise fail.
self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    event.respondWith(
        fetch(req).then((res) => {
            // Cache successful HTML/CSS/JS/IMG responses for offline fallback.
            const ct = res.headers.get('content-type') || '';
            if (res.ok && (ct.includes('text/html') || ct.includes('text/css') ||
                           ct.includes('javascript') || ct.startsWith('image/'))) {
                const copy = res.clone();
                caches.open(VERSION).then((c) => c.put(req, copy)).catch(() => {});
            }
            return res;
        }).catch(() => caches.match(req))
    );
});
