import test from 'node:test';
import assert from 'node:assert/strict';
import { jatah, Pembaca } from '../../resources/js/pembaca.js';

const layar = [{ ayat: 1, kata: 8 }, { ayat: 2, kata: 20 }, { ayat: 3, kata: 400 }];

test('waktu yang dibutuhkan mengikuti panjang ayat, dengan batas bawah dan atas', () => {
    assert.equal(jatah(1), 2);
    assert.equal(jatah(20), 5);
    assert.equal(jatah(400), 15);
});

test('ayat dihitung satu per satu dari atas, bukan semuanya sekaligus', () => {
    const p = new Pembaca(30);
    for (let i = 0; i < 6; i++) p.detak(1, layar);
    assert.deepEqual([p.detik, p.ayat, p.membaca], [6, 1, false]);
    p.detak(1, layar);
    assert.equal(p.ayat, 2);
    for (let i = 0; i < 15; i++) p.detak(1, layar);
    assert.deepEqual([p.ayat, p.membaca], [3, true]);
});

test('menggulir cepat melewati banyak ayat tidak dihitung membaca', () => {
    const p = new Pembaca(286);
    for (let i = 0; i < 40; i++) p.detak(0.25, [{ ayat: i + 1, kata: 12 }]);
    assert.deepEqual([p.ayat, p.membaca], [0, false]);
});

test('ayat yang sudah selesai tidak dihitung dua kali', () => {
    const p = new Pembaca(30);
    for (let i = 0; i < 60; i++) p.detak(1, [{ ayat: 1, kata: 4 }]);
    assert.deepEqual([p.ayat, p.detik, p.membaca], [1, 60, false]);
});

test('halaman tanpa ayat hanya mencatat lama dibuka', () => {
    const p = new Pembaca(0);
    p.detak(1, []);
    assert.deepEqual([p.ayat, p.detik, p.membaca], [0, 1, false]);
});

test('ambil() hanya memberi tambahan sejak laporan sebelumnya', () => {
    const p = new Pembaca(3);
    for (let i = 0; i < 30; i++) p.detak(1, layar);
    assert.deepEqual(p.ambil(), { d: 30, a: 3, m: 1 });
    assert.equal(p.ambil(), null);
    p.detak(1, layar);
    assert.deepEqual(p.ambil(), { d: 1, a: 0, m: 0 });
});
