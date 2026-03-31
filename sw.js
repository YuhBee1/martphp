/**
 * Paramount E-mart — Service Worker
 * Caches key assets and serves the offline page when network is unavailable.
 */
var CACHE_NAME = 'paramount-emart-v6';
var OFFLINE_URL = '/offline';

var PRECACHE_URLS = [
  '/',
  '/offline',
  '/css/style.css?v=6.0',
  '/css/popups.css?v=6.0',
  '/css/themes.css?v=6.0',
  '/js/theme.js?v=6.0',
  '/js/app.js?v=6.0',
  '/js/htmx.min.js',
  '/images/logo.png',
  '/images/icons/favicon-32.png',
  '/manifest.json'
];

self.addEventListener('install', function (e) {
  e.waitUntil(
    caches.open(CACHE_NAME).then(function (cache) {
      return cache.addAll(PRECACHE_URLS);
    })
  );
  self.skipWaiting();
});

self.addEventListener('activate', function (e) {
  e.waitUntil(
    caches.keys().then(function (names) {
      return Promise.all(
        names.filter(function (n) { return n !== CACHE_NAME; })
             .map(function (n) { return caches.delete(n); })
      );
    })
  );
  self.clients.claim();
});

self.addEventListener('fetch', function (e) {
  // Only handle GET requests
  if (e.request.method !== 'GET') return;

  // Skip API and partial requests — always go to network
  var url = new URL(e.request.url);
  if (url.pathname.startsWith('/api/') || url.pathname.startsWith('/partials/')) return;

  e.respondWith(
    fetch(e.request)
      .then(function (response) {
        // Cache successful responses for static assets
        if (response.ok && (url.pathname.match(/\.(css|js|png|jpg|webp|svg|woff2?)$/) || url.pathname === '/')) {
          var clone = response.clone();
          caches.open(CACHE_NAME).then(function (cache) {
            cache.put(e.request, clone);
          });
        }
        return response;
      })
      .catch(function () {
        // Try cache first, then offline page for navigation requests
        return caches.match(e.request).then(function (cached) {
          if (cached) return cached;
          if (e.request.mode === 'navigate') {
            return caches.match(OFFLINE_URL);
          }
          return new Response('', { status: 503 });
        });
      })
  );
});
