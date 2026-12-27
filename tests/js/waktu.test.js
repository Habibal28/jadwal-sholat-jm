import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';
import { hitung, panjang, pendek, saat, suasana, tanggalWib } from '../../resources/js/waktu.js';

const { hari, kasus } = JSON.parse(readFileSync(new URL('../fixtures/waktu.json', import.meta.url)));
const ms = (wib) => Date.parse(`${wib.replace(' ', 'T')}+07:00`);

// Dijalankan ulang di beberapa zona waktu perangkat: WIB, WIT, UTC, dan Los Angeles.
for (const zona of ['Asia/Jakarta', 'Asia/Jayapura', 'UTC', 'America/Los_Angeles']) {
    test(`semua kasus waktu, perangkat ${zona}`, () => {
        process.env.TZ = zona;
        for (const k of kasus) {
            const h = hitung(hari, ms(k.wib));
            const { nama, jam, sisa, tanggal } = h.berikut;
            assert.deepEqual({ nama, jam, sisa, tanggal, suasana: h.suasana }, { nama: k.nama, jam: k.jam, sisa: k.sisa, tanggal: k.tanggal, suasana: k.suasana }, k.wib);
            const aktif = h.baris.filter((b) => b.keadaan === 'berikut');
            assert.equal(aktif.length, 1);
            assert.equal(aktif[0].jam, k.jam);
        }
    });
}

test('akhir data tidak meminjam jam tahun lain', () => {
    assert.equal(hitung(hari, ms('2027-12-31 21:00:00')).berikut, null);
    assert.equal(hitung(hari, ms('2028-01-01 08:00:00')).ada, false);
});

test('format tanggal', () => {
    assert.equal(panjang('2026-12-28'), 'Senin, 28 Desember 2026');
    assert.equal(pendek('2026-12-28'), 'Senin, 28 Des 2026');
    assert.equal(tanggalWib(ms('2027-01-01 00:00:00')), '2027-01-01');
});

test('skrip awal di <head> memilih suasana yang sama untuk setiap menit', () => {
    const skrip = readFileSync(new URL('../../resources/js/awal.js', import.meta.url), 'utf8');
    const t = '2026-12-28';
    for (let i = 0; i < 1440; i++) {
        const kini = saat(t, '00:00') + i * 60000 + 30000;
        let hasil;
        vm.runInNewContext(skrip, {
            JSON, URLSearchParams, location: { search: '' }, localStorage: { getItem: () => null },
            Date: class extends Date { static now() { return kini; } },
            document: {
                documentElement: { classList: { add() {} }, style: { setProperty() {} }, hasAttribute: () => false, setAttribute: (_, v) => { hasil = v; } },
                getElementById: () => ({ textContent: JSON.stringify({ kota: 'x', hari: { x: hari } }) }),
            },
        });
        assert.equal(hasil, suasana(hari[t], t, kini), `menit ke-${i}`);
    }
});
