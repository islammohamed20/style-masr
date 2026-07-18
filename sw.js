const CACHE = 'stylemasr-v3';
const STATIC_CACHE = 'stylemasr-static-v3';
const IMMUTABLE_CACHE = 'stylemasr-immutable-v3';

const PRECACHE_URLS = [
  '/',
  '/products',
  '/manifest.json',
  '/offline.html',
  '/images/icon-192x192.png',
  '/images/icon-384x384.png',
  '/images/icon-512x512.png'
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

  // Skip non-GET
  if (req.method !== 'GET') return;

  // CDN resources: cache-first (immutable)
  if (CDN_CACHE.some(domain => url.hostname.includes(domain))) {
    event.respondWith(
      caches.open(IMMUTABLE_CACHE).then(cache =>
        cache.match(req).then(cached =>
          (cached || fetch(req).then(res => {
            cache.put(req, res.clone());
            return res;
          }))
        )
      )
    );
    return;
  }

  // Static assets (build files): cache-first
  if (url.pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|ico|webp|woff2?|ttf|eot)$/)) {
    event.respondWith(
      caches.open(STATIC_CACHE).then(cache =>
        cache.match(req).then(cached =>
          (cached || fetch(req).then(res => {
            cache.put(req, res.clone());
            return res;
          }))
        )
      )
    );
    return;
  }

  // Navigation (HTML pages): network-first with offline fallback
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).then(res => {
        const copy = res.clone();
        caches.open(CACHE).then(cache => cache.put(req, copy));
        return res;
      }).catch(() =>
        caches.match(req).then(cached => cached || caches.match('/offline.html'))
      )
    );
    return;
  }

  // Everything else: stale-while-revalidate
  event.respondWith(
    caches.open(CACHE).then(cache =>
      cache.match(req).then(cached => {
        const fetchPromise = fetch(req).then(res => {
          cache.put(req, res.clone());
          return res;
        }).catch(() => null);
        return cached || fetchPromise || new Response('', { status: 408 });
      })
    )
  );
});
