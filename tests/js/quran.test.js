import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { bacaPenanda, cocok, rujukan, ukuranBaru } from '../../resources/js/quran.js';

const daftar = JSON.parse(readFileSync(new URL('../../resources/data/quran/surah.json', import.meta.url), 'utf8'));
const cari = (q) => daftar.filter((s) => cocok(q, s)).map((s) => s.nomor);

test('nama surah ditemukan dengan berbagai ejaan', () => {
    for (const [q, n] of [['Al-Mulk', 67], ['almulk', 67], ['al mulk', 67], ['mulk', 67], ['at-tawbah', 9], ['attaubah', 9], ['kahfi', 18], ['Al Kahfi', 18],
        ['yasin', 36], ['ya sin', 36], ['yaasiin', 36], ['ash-shams', 91], ['asy syams', 91], ['al kautsar', 108], ['kawthar', 108], ['waqiah', 56], ["Al-Waqi'ah", 56],
        ['insyirah', 94], ['al lahab', 111], ['masad', 111], ['quraisy', 106], ['ali imran', 3], ['annisa', 4], ['adz dzariyat', 51], ['luqman', 31], ['ar rahman', 55]]) {
        assert.ok(cari(q).includes(n), `${q} -> ${cari(q)}`);
        assert.ok(cari(q).length <= 4, `${q} terlalu banyak: ${cari(q)}`);
    }
});
test('setiap surah ditemukan dari namanya sendiri', () => {
    for (const s of daftar) assert.ok(cari(s.nama).includes(s.nomor) && cari(s.alias).includes(s.nomor), s.nama);
});
test('nomor, kotak kosong, dan yang tidak ada', () => {
    assert.deepEqual(cari('67'), [67]);
    assert.deepEqual(cari('11'), [11, 110, 111, 112, 113, 114]);
    assert.equal(cari(' ').length, 114);
    assert.deepEqual(cari('xyz'), []);
    assert.deepEqual(cari('!!'), []);
    assert.deepEqual(cari('999'), []);
});
test('rujukan ayat', () => {
    assert.deepEqual(rujukan('67:3'), { surah: 67, ayat: 3 });
    assert.deepEqual(rujukan(' 2 : 255 '), { surah: 2, ayat: 255 });
    assert.equal(rujukan('67'), null);
    assert.equal(rujukan('67:'), null);
});
test('ukuran huruf berhenti di 25 dan 43', () => {
    assert.equal(ukuranBaru(31, 1), 34);
    assert.equal(ukuranBaru(43, 1), 43);
    assert.equal(ukuranBaru(25, -1), 25);
});
test('penanda rusak diabaikan', () => {
    assert.deepEqual(bacaPenanda('67:3'), { surah: 67, ayat: 3 });
    for (const x of [null, '', 'x', '0:1', '115:1', '2:287', '{"a":1}']) assert.equal(bacaPenanda(x), null);
});
