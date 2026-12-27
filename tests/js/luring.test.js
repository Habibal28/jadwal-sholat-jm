import test from 'node:test';
import assert from 'node:assert/strict';
import { berkasKota } from '../../resources/js/luring.js';

test('jadwal tahun depan ikut disimpan sepanjang Desember', () => {
    assert.deepEqual(berkasKota('kota-malang', '2027-03-10'), ['/jadwal/kota-malang', '/data/jadwal/kota-malang/2027.json']);
    assert.deepEqual(berkasKota('kota-malang', '2026-12-01'), ['/jadwal/kota-malang', '/data/jadwal/kota-malang/2026.json', '/data/jadwal/kota-malang/2027.json']);
});
