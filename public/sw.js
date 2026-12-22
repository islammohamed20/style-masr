const CACHE = 'stylemasr-v10';
const STATIC_CACHE = 'stylemasr-static-v8';
const IMMUTABLE_CACHE = 'stylemasr-immutable-v7';

const PRECACHE_URLS = [
  '/',
  '/products',
  '/manifest.json',
  '/pwa-manifest.json',
  '/offline.html',
  '/images/icon-192x192.png',
  '/images/icon-384x384.png',
  '/images/icon-512x512.png',
  '/images/app-icon-192.png',
  '/images/app-icon-512.png'
];

const CDN_CACHE = [
  'fonts.googleapis.com',
  'fonts.gstatic.com',
  'cdnjs.cloudflare.com'
];

self.addEventListener('install', event => {
  self.skipWaiting();
  event.waitUntil(
    caches.open(CACHE).then(cache =>
      cache.addAll(PRECACHE_URLS).catch(() => {})
    )
  );
});

// Allow the page to force activation of a waiting SW (used for auto-update)
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys =>
      Promise.all(
        keys.map(key => {
          if (![CACHE, STATIC_CACHE, IMMUTABLE_CACHE].includes(key)) {
            return caches.delete(key);
          }
          return Promise.resolve();
        })
      )
    ).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', event => {
  const req = event.request;
  const url = new URL(req.url);

  // Skip non-GET and unsupported schemes (e.g. chrome-extension://)
  if (req.method !== 'GET') return;
  if (!url.protocol.startsWith('http')) return;

  // Never cache authenticated/admin pages. HTML can contain user-specific
  // names, cart counts, orders, and dashboard data.
  if (url.pathname.startsWith('/control-style') ||
      url.pathname.startsWith('/profile') ||
      url.pathname.startsWith('/orders') ||
      url.pathname.startsWith('/checkout') ||
      url.pathname.startsWith('/cart') ||
      url.pathname.startsWith('/wishlist')) {
    event.respondWith(fetch(req));
    return;
  }

  // CDN resources: cache-first (immutable), only cache OK responses
  if (CDN_CACHE.some(domain => url.hostname.includes(domain))) {
    event.respondWith(
      caches.open(IMMUTABLE_CACHE).then(cache =>
        cache.match(req).then(cached => {
          if (cached) return cached;
          return fetch(req).then(res => {
            if (res.ok) cache.put(req, res.clone());
            return res;
          });
        })
      )
    );
    return;
  }

  // Static assets (build files): cache-first, only cache OK responses
  if (url.pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|ico|webp|woff2?|ttf|eot)$/)) {
    event.respondWith(
      caches.open(STATIC_CACHE).then(cache =>
        cache.match(req).then(cached => {
          if (cached) return cached;
          return fetch(req).then(res => {
            if (res.ok) cache.put(req, res.clone());
            return res;
          });
        })
      )
    );
    return;
  }

  // Navigation (HTML pages): network-first with offline fallback
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).then(res => {
        if (res.ok) {
          const copy = res.clone();
          caches.open(CACHE).then(cache => cache.put(req, copy));
        }
        return res;
      }).catch(() =>
        caches.match(req).then(cached => cached || caches.match('/offline.html'))
      )
    );
    return;
  }

  // API / AJAX requests: NEVER cache — always go to network (prevents stale
  // cart/wishlist counts and wrong data after add-to-cart/wishlist toggles)
  if (url.pathname.startsWith('/api/') || req.headers.get('X-Requested-With')) {
    event.respondWith(fetch(req).catch(() => new Response('', { status: 408 })));
    return;
  }

  // Everything else: stale-while-revalidate, only cache OK responses
  event.respondWith(
    caches.open(CACHE).then(cache =>
      cache.match(req).then(cached => {
        const fetchPromise = fetch(req).then(res => {
          if (res.ok) cache.put(req, res.clone());
          return res;
        }).catch(() => null);
        return cached || fetchPromise || new Response('', { status: 408 });
      })
    )
  );
});
