// Menguji widget WordPress di Chrome dengan jam dibekukan: `npm run test:wordpress`. Tidak perlu server.
import { chromium } from 'playwright-core';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';

const akar = new URL('../../', import.meta.url);
const baca = (f) => readFileSync(new URL(f, akar), 'utf8');
const css = baca('wordpress/jadwal-salat-jm/widget.css'), js = baca('wordpress/jadwal-salat-jm/widget.js');
const kota = Object.fromEntries(JSON.parse(baca('resources/data/kota.json')).map((k) => [k.slug, k.nama]));
const jadwal = (slug) => ({ ...JSON.parse(baca(`public/data/jadwal/${slug}/2026.json`)).jadwal, ...JSON.parse(baca(`public/data/jadwal/${slug}/2027.json`)).jadwal });
const potong = (slug, tgl) => Object.fromEntries(Object.entries(jadwal(slug)).filter(([t]) => t >= tgl).slice(0, 14));
const browser = await chromium.launch({ channel: 'chrome' });
let gagal = 0;

async function uji(nama, wib, isi, { hari, rute = 200, lebar = 326, zona = 'Asia/Jakarta' } = {}) {
    const k = await browser.newContext({ viewport: { width: lebar + 16, height: 400 }, timezoneId: zona });
    const p = await k.newPage(), galat = [];
    p.on('pageerror', (e) => galat.push(e.message));
    const tgl = wib.slice(0, 10);
    const data = { pilih: 'kota-surabaya', hari: hari ?? potong('kota-surabaya', tgl), kota, rute: 'https://uji.test/api/', situs: 'https://salat.jatimmandiri.id', ramadan: ['2027-02-08', '2027-03-09'] };
    const aman = JSON.stringify(data).replace(/&/g, '&amp;').replace(/"/g, '&quot;');
    await p.route('https://uji.test/**', (r) => {
        const m = r.request().url().match(/\/api\/([a-z-]+)$/);
        if (m) return r.fulfill({ status: rute, json: rute === 200 ? potong(m[1], tgl) : { code: 'x' } });
        return r.fulfill({ contentType: 'text/html', body: `<!doctype html><meta charset=utf-8><style>body{margin:8px;font-family:sans-serif}ul{padding-left:40px;margin:20px}li{margin:10px}${css}</style><div class="jms" data-jsjm="${aman}"><a class="jms-tombol jms-polos" href="#">Jadwal salat</a></div><script>${js}</script>` });
    });
    try {
        await p.clock.install({ time: new Date(`${wib}:00+07:00`) });
        await p.goto('https://uji.test/');
        await isi(p);
        assert.deepEqual(galat, []);
        console.log(`ok     ${nama}`);
    } catch (e) { gagal++; console.log(`GAGAL  ${nama}\n       ${e.message.split('\n').slice(0, 6).join('\n       ')}`); }
    await k.close();
}
const teks = (p, s) => p.locator(s).innerText().then((t) => t.replace(/\s+/g, ' ').trim());
const jam = (slug, tgl, i) => jadwal(slug)[tgl][i].replace(':', '.');

await Promise.all([
    uji('siang: berikutnya Zuhur, data sesuai', '2026-12-28T10:00', async (p) => {
        assert.equal(await teks(p, '.jms-berikut'), `Zuhur ${jam('kota-surabaya', '2026-12-28', 4)}`);
        assert.equal(await teks(p, '.jms-sisa'), '1 jam 34 menit lagi');
        assert.equal(await teks(p, '.jms-daftar'), 'Subuh 03.51 Zuhur 11.34 Asar 15.00 Magrib 17.50 Isya 19.06');
        assert.equal(await teks(p, 'li.berikut'), 'Zuhur 11.34');
        await p.clock.runFor(61000);
        assert.equal(await teks(p, '.jms-sisa'), '1 jam 33 menit lagi');
    }),
    uji('malam tahun baru: Subuh besok, lalu ganti hari', '2026-12-31T23:59', async (p) => {
        assert.equal(await teks(p, '.jms-berikut'), `Subuh ${jam('kota-surabaya', '2027-01-01', 1)}`);
        assert.equal(await p.locator('li.berikut').count(), 0);
        await p.clock.runFor(90000);
        assert.match(await teks(p, '.jms-tanggal'), /1 Jan 2027/);
        assert.match(await teks(p, 'li.berikut'), /^Subuh/);
    }),
    uji('perangkat WIT tetap memakai WIB', '2026-12-28T17:49', async (p) => {
        assert.equal(await teks(p, '.jms-sisa'), '1 menit lagi');
        await p.clock.runFor(61000);
        assert.equal(await teks(p, '.jms-berikut'), 'Isya 19.06');
    }, { zona: 'Asia/Jayapura' }),
    uji('ganti kota, lalu diingat saat dibuka lagi', '2026-12-28T10:00', async (p) => {
        for (const _ of [1, 2]) {
            if (_ === 1) await p.locator('select').selectOption('kota-malang'); else await p.reload();
            await p.waitForFunction((t) => document.querySelector('.jms-berikut')?.textContent === t, `Zuhur ${jam('kota-malang', '2026-12-28', 4)}`);
            assert.equal(await p.locator('select').inputValue(), 'kota-malang');
            assert.equal(await p.locator('a.jms-tombol').getAttribute('href'), 'https://salat.jatimmandiri.id/jadwal/kota-malang');
        }
    }),
    uji('kota lain gagal dimuat: kembali ke kota semula', '2026-12-28T10:00', async (p) => {
        await p.locator('select').selectOption('kota-malang');
        await p.waitForFunction(() => document.querySelector('.jms-tanggal').textContent.includes('belum bisa'));
        assert.equal(await p.locator('select').inputValue(), 'kota-surabaya');
        assert.equal(await teks(p, '.jms-berikut'), 'Zuhur 11.34');
    }, { rute: 503 }),
    uji('halaman lama di cache: data diambil ulang', '2027-01-20T10:00', async (p) => {
        await p.waitForFunction((t) => document.querySelector('.jms-berikut')?.textContent === t, `Zuhur ${jam('kota-surabaya', '2027-01-20', 4)}`);
    }, { hari: potong('kota-surabaya', '2026-12-28') }),
    uji('tanpa data: tersisa tautan biasa', '2027-01-20T10:00', async (p) => {
        await p.waitForTimeout(300);
        assert.equal(await teks(p, '.jms'), 'Jadwal salat');
        assert.equal(await p.locator('select').count(), 0);
    }, { hari: {}, rute: 503 }),
    uji('Ramadan: Imsak tampil, tinggi tetap', '2027-02-10T02:00', async (p) => {
        assert.match(await teks(p, '.jms-daftar'), /^Imsak \d\d\.\d\d Subuh/);
        assert.match(await teks(p, 'li.berikut'), /^Subuh/);
        const d = await p.locator('.jms').boundingBox();
        assert.ok(d.height < 175, `tinggi ${d.height}`);
    }),
    ...[288, 326, 358].map((lebar) => uji(`tidak ada yang meluber di ${lebar} px`, '2027-02-10T16:00', async (p) => {
        assert.deepEqual(await p.evaluate(() => [...document.querySelectorAll('.jms *:not(option):not(select):not(svg *)')].filter((e) => e.scrollWidth > e.clientWidth + 1 && e.clientWidth).map((e) => e.className)), []);
        assert.equal(await p.evaluate(() => document.documentElement.scrollWidth > innerWidth), false);
    }, { lebar })),
]);
await browser.close();
console.log(gagal ? `\n${gagal} uji gagal` : '\nSemua uji widget lulus');
process.exit(gagal ? 1 : 0);
