/*
 * Service worker. Disajikan lewat /sw.js oleh App\Pwa\PekerjaLatar, yang mengisi VERSI dan ASET.
 * Aturannya: halaman dan data selalu mencoba jaringan dulu. Simpanan hanya dipakai kalau jaringan gagal,
 * supaya pembaruan jadwal tidak pernah tertahan (PRD P3).
 */
const VERSI = '__VERSI__';
const ASET = __ASET__;
const LURING = '/luring';
const AWALAN = 'salat-';
const simpanan = AWALAN + VERSI;
const BATAS_TUNGGU = 5000; // jaringan yang macet dianggap gagal, asalkan ada simpanan

const COCOK = { ignoreSearch: true, ignoreVary: true };
const kunci = (url) => new URL(url, self.location.origin).pathname;
const halamanAtauData = (p) => p === '/' || p === '/quran' || p === '/tentang' || /^\/(jadwal|imsakiyah)\/[a-z-]+$/.test(p) || p === '/imsakiyah'
    || /^\/quran\/\d+(\/\d+\.json)?$/.test(p) || /^\/data\/jadwal\/[a-z-]+\/\d{4}\.json$/.test(p);

/** Hanya jawaban utuh dari situs sendiri yang disimpan. Halaman galat dan 404 tidak pernah disimpan. */
async function simpan(url, jawaban) {
    if (jawaban.ok && jawaban.type === 'basic' && !jawaban.redirected) {
        await (await caches.open(simpanan)).put(kunci(url), jawaban);
    }
}

async function ambilDanSimpan(url) {
    const jawaban = await fetch(url, { cache: 'no-cache' });
    await simpan(url, jawaban);
}

self.addEventListener('install', (e) => e.waitUntil((async () => {
    const cache = await caches.open(simpanan);
    await cache.addAll([...ASET, ...__HALAMAN__].map((u) => new Request(u, { cache: 'no-cache' })));
    // Halaman yang pernah dibuka diambil ulang, supaya tetap ada setelah rilis baru.
    for (const nama of await caches.keys()) {
        if (!nama.startsWith(AWALAN) || nama === simpanan) continue;
        for (const { url } of await (await caches.open(nama)).keys()) {
            if (halamanAtauData(kunci(url)) && !(await cache.match(kunci(url)))) await ambilDanSimpan(url).catch(() => {});
        }
    }
    await self.skipWaiting();
})()));

self.addEventListener('activate', (e) => e.waitUntil((async () => {
    for (const nama of await caches.keys()) if (nama.startsWith(AWALAN) && nama !== simpanan) await caches.delete(nama);
    await self.clients.claim();
})()));

/** Halaman meminta jadwal setahun dan halamannya sendiri disimpan, karena kunjungan pertama belum lewat sini. */
self.addEventListener('message', (e) => {
    const daftar = Array.isArray(e.data?.simpan) ? e.data.simpan.filter((u) => typeof u === 'string' && halamanAtauData(kunci(u))) : [];
    e.waitUntil(Promise.allSettled(daftar.map((u) => ambilDanSimpan(kunci(u)))));
});

async function jaringanDulu(e, cadangan) {
    const lama = () => caches.match(kunci(e.request.url), COCOK);
    const jaringan = fetch(e.request).then((j) => {
        e.waitUntil(simpan(e.request.url, j.clone()));
        return j;
    });
    jaringan.catch(() => {});
    const macet = new Promise((r) => setTimeout(r, BATAS_TUNGGU)).then(lama);
    try {
        const jawaban = await Promise.race([jaringan, macet.then((j) => j ?? jaringan)]);
        return jawaban.status >= 500 ? (await lama()) ?? jawaban : jawaban;
    } catch {
        return (await lama()) ?? (cadangan ? await caches.match(cadangan, COCOK) : null) ?? Response.error();
    }
}

self.addEventListener('fetch', (e) => {
    const url = new URL(e.request.url);
    if (e.request.method !== 'GET' || url.origin !== self.location.origin) return;
    if (url.pathname === '/statistik') return; // kalau dicegat, jendela kata sandi browser tidak muncul
    if (ASET.includes(url.pathname)) {
        e.respondWith(caches.match(url.pathname, COCOK).then((j) => j ?? fetch(e.request)));
    } else if (halamanAtauData(url.pathname)) {
        e.respondWith(jaringanDulu(e, e.request.mode === 'navigate' ? LURING : null));
    } else if (e.request.mode === 'navigate' && !/\.\w+$/.test(url.pathname)) {
        e.respondWith(fetch(e.request).catch(async () => (await caches.match(LURING, COCOK)) ?? Response.error()));
    }
});
