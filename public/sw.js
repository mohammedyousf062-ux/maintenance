const CACHE = 'mr-v1';

self.addEventListener('fetch', event => {
    const req = event.request;
    const path = new URL(req.url).pathname;

    // Remove saved household pages on logout
    if (req.method === 'POST' && path === '/logout') {
        event.waitUntil(caches.delete(CACHE));
        return;
    }
    const page = path === '/dashboard' || /^\/tasks\/\d+\/history$/.test(path);
    const asset = path.startsWith('/build/');
    if (req.method !== 'GET' || !(page || asset)) return;

    // Network first, saved copy when offline
    event.respondWith(
        fetch(req).then(res => {
            if (res.ok && !res.redirected) {
                const copy = res.clone();
                caches.open(CACHE).then(c => c.put(req, copy));
            }
            return res;
        }).catch(() => caches.match(req).then(hit => hit || Response.error()))
    );
});

self.addEventListener('push', event => {
    const data = event.data.json();
    event.waitUntil(self.registration.showNotification(data.title, { body: data.body, icon: '/icon-192.png' }));
});

self.addEventListener('notificationclick', event => {
    event.notification.close();
    event.waitUntil(clients.openWindow('/dashboard'));
});
