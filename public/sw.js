const SW_VERSION = 'sau-pwa-v1';
const STATIC_CACHE = `${SW_VERSION}-static`;
const PAGE_CACHE = `${SW_VERSION}-pages`;
const TICKET_CACHE = `${SW_VERSION}-tickets`;

const OFFLINE_URL = '/offline.html';

const PRECACHE_URLS = [
  '/',
  OFFLINE_URL,
  '/manifest.webmanifest',
  '/favicon.ico',
  '/favicon.png',
  '/pwa/icon-192.png',
  '/pwa/icon-512.png',
];

const BYPASS_PREFIXES = [
  '/admin',
  '/payment',
  '/midtrans',
  '/doku',
  '/logout',
  '/logout-visitor',
  '/tiket/beli',
  '/tiket/payment',
  '/tiket/store',
];

function isBypassPath(pathname) {
  return BYPASS_PREFIXES.some((prefix) => pathname.startsWith(prefix));
}

function isTicketOrHistoryPath(pathname) {
  return pathname.startsWith('/dashboard') || pathname.startsWith('/tiket/sukses');
}

function isStaticAssetPath(pathname) {
  return (
    pathname.startsWith('/build/') ||
    pathname.startsWith('/images/') ||
    pathname.startsWith('/img/') ||
    pathname.startsWith('/pwa/') ||
    pathname.endsWith('.css') ||
    pathname.endsWith('.js') ||
    pathname.endsWith('.png') ||
    pathname.endsWith('.jpg') ||
    pathname.endsWith('.jpeg') ||
    pathname.endsWith('.webp') ||
    pathname.endsWith('.svg') ||
    pathname.endsWith('.woff') ||
    pathname.endsWith('.woff2')
  );
}

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(STATIC_CACHE).then((cache) => cache.addAll(PRECACHE_URLS)).catch(() => undefined)
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => {
      return Promise.all(
        keys
          .filter((key) => !key.startsWith(SW_VERSION))
          .map((key) => caches.delete(key))
      );
    }).then(() => self.clients.claim())
  );
});

self.addEventListener('message', (event) => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});

async function networkFirst(request, cacheName, fallbackRequest) {
  const cache = await caches.open(cacheName);
  try {
    const fresh = await fetch(request);
    if (fresh && fresh.ok) {
      cache.put(request, fresh.clone());
    }
    return fresh;
  } catch (error) {
    const cached = await cache.match(request);
    if (cached) return cached;
    if (fallbackRequest) {
      const fallback = await caches.match(fallbackRequest);
      if (fallback) return fallback;
    }
    throw error;
  }
}

async function cacheFirst(request, cacheName) {
  const cache = await caches.open(cacheName);
  const cached = await cache.match(request);
  if (cached) return cached;
  const fresh = await fetch(request);
  if (fresh && fresh.ok) {
    cache.put(request, fresh.clone());
  }
  return fresh;
}

self.addEventListener('fetch', (event) => {
  const { request } = event;
  if (request.method !== 'GET') return;

  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;

  const { pathname } = url;
  if (isBypassPath(pathname)) return;

  if (request.mode === 'navigate') {
    if (isTicketOrHistoryPath(pathname)) {
      event.respondWith(networkFirst(request, TICKET_CACHE, OFFLINE_URL));
      return;
    }

    event.respondWith(networkFirst(request, PAGE_CACHE, OFFLINE_URL));
    return;
  }

  if (isStaticAssetPath(pathname)) {
    event.respondWith(cacheFirst(request, STATIC_CACHE));
  }
});
