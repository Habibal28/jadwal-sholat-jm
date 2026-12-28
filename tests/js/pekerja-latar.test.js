import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

/** Menjalankan sw.js di luar browser, lalu melihat apakah sebuah permintaan dicegat. */
function dicegat(path, mode = 'navigate') {
    const penangan = {};
    const asal = 'https://contoh.test';
    const skrip = readFileSync(new URL('../../resources/js/sw.js', import.meta.url), 'utf8')
        .replace('__VERSI__', 'uji').replace('__ASET__', '[]').replace('__HALAMAN__', '[]');
    vm.runInNewContext(skrip, {
        URL, Response, setTimeout: () => {},
        self: { location: { origin: asal }, addEventListener: (nama, f) => { penangan[nama] = f; } },
        caches: { match: async () => undefined, open: async () => ({ put: async () => {} }) },
        fetch: async () => new Response('', { status: 401 }),
    });
    let ya = false;
    penangan.fetch({ request: { url: asal + path, method: 'GET', mode }, respondWith: (p) => { ya = true; Promise.resolve(p).catch(() => {}); }, waitUntil: () => {} });
    return ya;
}

test('halaman statistik tidak dicegat, supaya browser menampilkan jendela kata sandi', () => {
    assert.equal(dicegat('/statistik'), false);
    assert.equal(dicegat('/statistik?hari=30'), false);
});

test('halaman lain tetap dilayani saat luring', () => {
    for (const p of ['/', '/jadwal/kota-malang', '/tentang', '/halaman-lain']) assert.equal(dicegat(p), true, p);
});
