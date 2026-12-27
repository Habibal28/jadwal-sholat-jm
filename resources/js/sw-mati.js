/* Disajikan saat PWA=false: menghapus simpanan dan mencabut service worker dari perangkat. */
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil((async () => {
    for (const nama of await caches.keys()) if (nama.startsWith('salat-')) await caches.delete(nama);
    await self.registration.unregister();
})()));
