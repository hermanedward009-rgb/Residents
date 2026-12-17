/* Block L Residents Portal — service worker (push + static asset cache). */
const CACHE_VERSION = 'blockl-portal-static-v3';
const OFFLINE_URL = '/offline.html';

const PRECACHE_ASSETS = [
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/images/icon-192.png',
    '/images/icon-512.png',
    '/css/portal.css',
    '/js/push.js',
    '/js/live-alerts.js',
    '/js/pwa-install.js',
    '/favicon.ico',
];

const STATIC_PATH_PATTERN = /\.(?:css|js|png|jpg|jpeg|webp|ico|svg|woff2?)$/i;

const NETWORK_ONLY_PREFIXES = [
    '/admin',
    '/dashboard',
    '/electricity',
    '/internet',
    '/chat',
    '/profile',
    '/notifications',
    '/push/',
    '/avatars/',
    '/storage/',
    '/reports',
    '/advice',
    '/announcements',
    '/cleaning',
    '/residents',
    '/password',
    '/register',
    '/logout',
    '/pending-approval',
    '/sanctum',
    '/broadcasting',
    '/livewire',
    '/_debugbar',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_VERSION).then((cache) => cache.addAll(PRECACHE_ASSETS)).catch(() => undefined)
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((key) => key !== CACHE_VERSION).map((key) => caches.delete(key)))
        )
    );
    self.clients.claim();
});

function isSensitivePath(pathname) {
    if (pathname === '/' || pathname === '/login') {
        return false;
    }

    return NETWORK_ONLY_PREFIXES.some((prefix) => pathname.startsWith(prefix));
}

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    const { pathname } = url;

    if (request.mode === 'navigate') {
        if (pathname === '/login' || pathname === '/offline.html') {
            event.respondWith(networkFirstNavigation(request));
            return;
        }

        if (isSensitivePath(pathname)) {
            return;
        }

        event.respondWith(networkFirstNavigation(request));
        return;
    }

    if (
        pathname.startsWith('/images/icon-') ||
        pathname === '/manifest.webmanifest' ||
        STATIC_PATH_PATTERN.test(pathname)
    ) {
        event.respondWith(cacheFirstStatic(request));
    }
});

async function networkFirstNavigation(request) {
    try {
        return await fetch(request);
    } catch {
        const cache = await caches.open(CACHE_VERSION);
        const offline = await cache.match(OFFLINE_URL);
        if (offline) {
            return offline;
        }

        return new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain' } });
    }
}

async function cacheFirstStatic(request) {
    const cache = await caches.open(CACHE_VERSION);
    const cached = await cache.match(request);
    if (cached) {
        return cached;
    }

    try {
        const response = await fetch(request);
        if (response.ok) {
            await cache.put(request, response.clone());
        }

        return response;
    } catch {
        return cached || new Response('', { status: 504 });
    }
}

/* Web push (existing portal alerts) */
self.addEventListener('push', function (event) {
    let data = { title: 'Block L Portal', body: 'You have a new notification.', url: '/login' };
    if (event.data) {
        try {
            data = Object.assign(data, event.data.json());
        } catch (e) {
            data.body = event.data.text();
        }
    }

    const options = {
        body: data.body,
        icon: '/images/icon-192.png',
        badge: '/images/icon-192.png',
        vibrate: [200, 100, 200, 100, 200],
        tag: data.tag || 'blockl-portal-' + Date.now(),
        renotify: true,
        requireInteraction: false,
        silent: false,
        data: { url: data.url || '/login' },
    };

    event.waitUntil(self.registration.showNotification(data.title, options));
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
  const raw = event.notification.data?.url || '/login';
    const url = raw.startsWith('http') ? raw : new URL(raw, self.location.origin).href;
    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            for (const client of clientList) {
                if (client.url.startsWith(self.location.origin) && 'focus' in client) {
                    if ('navigate' in client) {
                        return client.navigate(url).then(() => client.focus());
                    }
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(url);
            }
        })
    );
});