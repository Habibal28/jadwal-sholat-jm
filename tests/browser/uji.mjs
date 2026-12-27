// Uji di Chrome dengan jam dibekukan. Jalankan `php artisan serve --port=8123` dulu, lalu `npm run test:browser`.
import { chromium } from 'playwright-core';
import assert from 'node:assert/strict';
import { mkdirSync } from 'node:fs';

const URL_DASAR = process.env.URL_UJI ?? 'http://localhost:8123';
const GAMBAR = process.env.GAMBAR; // folder tangkapan layar, opsional
if (GAMBAR) mkdirSync(GAMBAR, { recursive: true });
const browser = await chromium.launch({ channel: 'chrome' });
const HP = { width: 390, height: 844 };
const LAPTOP = { width: 1280, height: 800 };
let gagal = 0;

async function uji(nama, { wib, layar = HP, ...opsi }, isi) {
    const konteks = await browser.newContext({ baseURL: URL_DASAR, viewport: layar, timezoneId: 'Asia/Jakarta', ...opsi });
    const hal = await konteks.newPage();
    const galat = [];
    hal.on('pageerror', (e) => galat.push(e.message));
    hal.on('console', (m) => { if (m.type() === 'error' && !m.text().includes('Failed to load resource')) galat.push(m.text()); });
    try {
        if (wib) await hal.clock.install({ time: new Date(`${wib}+07:00`) });
        await isi(hal, konteks);
        assert.deepEqual(galat, [], 'galat di konsol');
        console.log(`ok     ${nama}`);
    } catch (e) {
        gagal++;
        console.log(`GAGAL  ${nama}\n       ${e.message.split('\n').slice(0, 12).join('\n       ')}`);
    }
    await konteks.close();
}
const judul = (hal) => hal.locator('h1 [x-text=judul]').innerText();
const tunggu = (hal, teks) => hal.waitForFunction((t) => document.querySelector('h1 [x-text=judul]')?.textContent.includes(t), teks, { timeout: 5000 });
const suasana = (hal) => hal.evaluate(() => document.documentElement.dataset.suasana);

const daftar = [];
const saring = process.argv[2]; // contoh: npm run test:browser -- sore
const tambah = (...a) => { if (!saring || a[0].includes(saring)) daftar.push(a); };

tambah('sore: isi, hitung mundur berganti tepat di menit', { wib: '2026-12-28T16:37:00' }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    await tunggu(hal, 'Magrib 1 jam 13 menit lagi');
    await hal.clock.pauseAt(new Date('2026-12-28T16:37:30+07:00'));
    assert.equal(await suasana(hal), 'sore');
    assert.equal(await hal.locator('[data-keadaan=berikut]').innerText().then((t) => t.replace(/\s+/g, ' ')), 'Magrib 17.50');
    await hal.clock.runFor(29000);
    assert.equal(await judul(hal), 'Magrib 1 jam 13 menit lagi');
    await hal.clock.runFor(1100);
    assert.equal(await judul(hal), 'Magrib 1 jam 12 menit lagi');
});
tambah('perangkat WIT, malam tahun baru melewati tengah malam', { wib: '2026-12-31T23:58:30', timezoneId: 'Asia/Jayapura' }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    await tunggu(hal, 'Subuh 3 jam 55 menit lagi');
    assert.equal(await hal.locator('[data-keadaan=berikut]').innerText().then((t) => t.replace(/\s+/g, ' ')), 'Subuh besok 03.53');
    assert.match(await hal.locator('[x-text=tanggalPendek]').innerText(), /Kamis, 31 Des 2026/);
    await hal.clock.runFor(91000);
    await hal.waitForFunction(() => document.querySelector('[x-text=tanggalPendek]').textContent.includes('Jumat, 1 Jan 2027'));
    assert.match(await judul(hal), /^Subuh 3 jam 53 menit/);
});
tambah('tab lama ditinggal sebulan langsung diperbarui', { wib: '2026-12-28T10:00:00' }, async (hal) => {
    await hal.goto('/jadwal/kota-malang');
    await tunggu(hal, 'Zuhur');
    await hal.clock.setSystemTime(new Date('2027-02-10T16:00:00+07:00'));
    await hal.evaluate(() => document.dispatchEvent(new Event('visibilitychange')));
    await tunggu(hal, 'Magrib');
    assert.match(await hal.locator('[x-text=tanggalPendek]').textContent(), /Rabu, 10 Feb 2027/);
});
tambah('tahun tanpa data: pesan jelas dan tidak ada jam', { wib: '2028-01-05T10:00:00' }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    await tunggu(hal, 'Jadwal tahun 2028 belum tersedia.');
    assert.equal(await hal.locator('ul[aria-label="Jadwal hari ini"]').isVisible(), false);
    assert.equal(await hal.locator('p[x-text=jam]').textContent(), '');
});
tambah('31 Desember 2027 malam: jadwal hari ini ada, besok belum', { wib: '2027-12-31T21:00:00' }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    await tunggu(hal, 'Jadwal tahun 2028 belum tersedia.');
    assert.equal(await hal.locator('[data-keadaan=lewat]').count(), 6);
});
tambah('ganti kota tanpa muat ulang, tombol Kembali, kota diingat', { wib: '2026-12-28T16:00:00' }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    await hal.evaluate(() => { window.tanda = 1; });
    await hal.getByRole('link', { name: /Ganti kota/ }).click();
    await hal.getByLabel('Cari kota atau kabupaten').fill('banyu');
    assert.equal(await hal.locator('dialog li:visible').count(), 1);
    await hal.clock.runFor(300);
    if (GAMBAR) await hal.screenshot({ animations: 'disabled', path: `${GAMBAR}/pilih-kota-hp.png` });
    await hal.getByRole('link', { name: 'Kabupaten Banyuwangi' }).click();
    await hal.waitForURL('**/jadwal/kabupaten-banyuwangi');
    assert.equal(await hal.evaluate(() => window.tanda), 1, 'halaman termuat ulang');
    assert.equal(await hal.title(), 'Jadwal Salat Kabupaten Banyuwangi Hari Ini');
    assert.match(decodeURIComponent(await hal.getByRole('link', { name: 'Kirim ke WhatsApp' }).getAttribute('href')), /Banyuwangi[\s\S]*Magrib 17\.4\d[\s\S]*kabupaten-banyuwangi/);
    assert.equal(await hal.getByRole('link', { name: 'Ingatkan saya' }).getAttribute('href'), '/jadwal/kabupaten-banyuwangi/pengingat.ics');
    await hal.goBack();
    await hal.waitForFunction(() => document.title.includes('Surabaya'));
    await hal.goForward();
    await hal.waitForFunction(() => document.title.includes('Banyuwangi'));
    await hal.goto('/');
    await hal.waitForURL('**/jadwal/kabupaten-banyuwangi');
    await hal.reload();
    assert.match(await hal.title(), /Banyuwangi/);
});
tambah('gagal memuat kota: jadwal lama tetap ada, lalu Coba lagi berhasil', { wib: '2026-12-28T16:00:00' }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    await hal.route('**/data/jadwal/**', (r) => r.abort());
    await hal.getByRole('link', { name: /Ganti kota/ }).click();
    await hal.getByRole('link', { name: 'Kota Batu' }).click();
    await hal.getByText('Jadwal belum bisa dimuat.').waitFor();
    assert.match(await hal.title(), /Surabaya/);
    await tunggu(hal, 'Magrib');
    await hal.unroute('**/data/jadwal/**');
    await hal.getByRole('button', { name: 'Coba lagi' }).click();
    await hal.waitForFunction(() => document.title.includes('Kota Batu'));
    assert.equal(await hal.getByText('Jadwal belum bisa dimuat.').isVisible(), false);
});
tambah('keyboard: buka dialog, Esc, fokus kembali; kota tidak ditemukan', { wib: '2026-12-28T16:00:00' }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    const pemicu = hal.getByRole('link', { name: /Ganti kota/ });
    await pemicu.focus();
    await hal.keyboard.press('Enter');
    assert.equal(await hal.evaluate(() => document.activeElement.id), 'cari-kota');
    await hal.keyboard.type('jakarta');
    await hal.getByText('Kota tidak ditemukan. Baru tersedia untuk Jawa Timur.').waitFor();
    await hal.keyboard.press('Escape');
    if (await hal.locator('dialog').isVisible()) await hal.keyboard.press('Escape'); // Esc pertama mengosongkan kotak cari
    assert.equal(await hal.locator('dialog').isVisible(), false);
    assert.equal(await pemicu.evaluate((e) => e === document.activeElement), true);
});
tambah('penyimpanan ditolak: halaman tetap jalan', { wib: '2026-12-28T16:00:00' }, async (hal) => {
    await hal.addInitScript(() => Object.defineProperty(window, 'localStorage', { get() { throw new Error('ditolak'); } }));
    await hal.goto('/');
    await tunggu(hal, 'Magrib');
});
tambah('offline memberi tahu pengunjung', { wib: '2026-12-28T16:00:00' }, async (hal, k) => {
    await hal.goto('/jadwal/kota-surabaya');
    await k.setOffline(true);
    await hal.getByText('Sedang offline.').waitFor();
});
tambah('tanpa JavaScript: jadwal dan daftar kota tetap ada', { javaScriptEnabled: false }, async (hal) => {
    await hal.goto('/');
    assert.match(await hal.locator('h1').innerText(), /lagi|belum/);
    assert.equal(await hal.locator('li.waktu').count(), 6);
    await hal.getByRole('link', { name: /Ganti kota/ }).click();
    await hal.getByRole('link', { name: 'Kota Malang' }).click();
    assert.match(await hal.title(), /Kota Malang/);
});
tambah('imsakiyah: hari ini disorot, pindah kota', { wib: '2027-02-10T10:00:00' }, async (hal) => {
    await hal.goto('/imsakiyah/kota-surabaya');
    assert.equal((await hal.locator('[data-hari-ini]').innerText()).replace(/\s+/g, ' ').slice(0, 11), '3Rab 10 Feb'.slice(0, 11));
    await hal.getByRole('link', { name: 'Ganti kota' }).click();
    await hal.getByRole('link', { name: 'Kota Kediri' }).click();
    await hal.waitForURL('**/imsakiyah/kota-kediri');
    const [unduhan] = await Promise.all([hal.waitForEvent('download'), hal.getByRole('link', { name: 'Unduh PDF' }).click()]);
    assert.equal(unduhan.suggestedFilename(), 'imsakiyah-kota-kediri-2027.pdf');
});
for (const lebar of [360, 390, 600, 768, 1024, 1280, 1920]) {
    tambah(`tanpa geser samping di ${lebar} px`, { wib: '2026-12-28T16:37:00', layar: { width: lebar, height: 800 } }, async (hal) => {
        for (const url of ['/jadwal/kabupaten-probolinggo', '/imsakiyah/kabupaten-probolinggo', '/tentang', '/tidak-ada']) {
            await hal.goto(url);
            const lebih = await hal.evaluate(() => document.documentElement.scrollWidth - innerWidth);
            assert.ok(lebih <= 0, `${url} lebih ${lebih} px`);
            if (GAMBAR && url !== '/tentang') await hal.screenshot({ path: `${GAMBAR}/${lebar}${url.replace(/\//g, '-')}.png` });
        }
    });
}
const WARNA = { malam: 'rgb(7, 11, 34)', fajar: 'rgb(29, 37, 87)', terbit: 'rgb(157, 185, 227)', siang: 'rgb(109, 181, 232)', sore: 'rgb(26, 36, 86)', petang: 'rgb(21, 26, 69)' };
for (const [jam, s] of [['02:30', 'malam'], ['04:30', 'fajar'], ['05:40', 'terbit'], ['13:00', 'siang'], ['16:37', 'sore'], ['18:20', 'petang']]) {
    for (const [n, layar] of [['hp', HP], ['laptop', LAPTOP]]) {
        tambah(`suasana ${s} ${n}`, { wib: `2026-12-28T${jam}:00`, layar }, async (hal) => {
            await hal.goto('/jadwal/kota-surabaya');
            await tunggu(hal, 'lagi');
            assert.equal(await suasana(hal), s);
            const warna = await hal.evaluate(() => getComputedStyle(document.querySelector('.langit-bidang')).getPropertyValue('--l1').trim());
            assert.equal(warna, WARNA[s], 'warna puncak langit');
            await hal.evaluate(() => document.fonts.ready);
            if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/suasana-${s}-${n}.png` });
        });
    }
}
// Beberapa halaman sekaligus supaya cepat; tiap uji punya konteks browser sendiri.
await Promise.all(Array.from({ length: 3 }, async () => { while (daftar.length) await uji(...daftar.shift()); }));
await browser.close();
console.log(gagal ? `\n${gagal} uji gagal` : '\nSemua uji browser lulus');
process.exit(gagal ? 1 : 0);
