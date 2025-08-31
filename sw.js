/* simple PWA cache */
const CACHE = 'bbs-v1';
const ASSETS = [
  '/newbbs/',
  '/newbbs/index.php',
  '/newbbs/assets/style.css',
  '/newbbs/assets/app.js',
  '/newbbs/manifest.webmanifest',
  '/newbbs/offline.html'
];

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(CACHE).then(c => c.addAll(ASSETS)));
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (e) => {
  const url = new URL(e.request.url);
  if (url.origin !== self.location.origin) return;

  // ナビゲーションは「ネット優先・だめならキャッシュ → さらにだめならオフライン頁」
  if (e.request.mode === 'navigate') {
    e.respondWith(
      fetch(e.request).then(res => {
        const copy = res.clone();
        caches.open(CACHE).then(c => c.put(e.request, copy));
        return res;
      }).catch(async () => {
        const cached = await caches.match(e.request);
        return cached || caches.match('/newbbs/offline.html');
      })
    );
    return;
  }

  // 静的アセットは stale-while-revalidate
  if (/\.(css|js|png|jpg|jpeg|webp|gif|svg|ico)$/.test(url.pathname)) {
    e.respondWith(
      caches.match(e.request).then(cached => {
        const fetchPromise = fetch(e.request).then(res => {
          caches.open(CACHE).then(c => c.put(e.request, res.clone()));
          return res;
        }).catch(() => cached);
        return cached || fetchPromise;
      })
    );
  }
});
