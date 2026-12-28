// Uji di Chrome dengan jam dibekukan. Jalankan `php artisan serve --port=8123` dulu, lalu `npm run test:browser`.
import { chromium } from 'playwright-core';
import assert from 'node:assert/strict';
import { mkdirSync, readFileSync } from 'node:fs';
import http from 'node:http';

const URL_DASAR = process.env.URL_UJI ?? 'http://localhost:8123';
const GAMBAR = process.env.GAMBAR; // folder tangkapan layar, opsional
if (GAMBAR) mkdirSync(GAMBAR, { recursive: true });
const browser = await chromium.launch({ channel: 'chrome' });
const HP = { width: 390, height: 844 };
const LAPTOP = { width: 1280, height: 800 };
let gagal = 0;

async function uji(nama, { wib, layar = HP, ...opsi }, isi) {
    const konteks = await browser.newContext({ baseURL: URL_DASAR, viewport: layar, timezoneId: 'Asia/Jakarta', serviceWorkers: 'block', ...opsi });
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
tambah('alquran: cari surah, nomor ayat, dan pesan kosong', {}, async (hal) => {
    await hal.goto('/quran');
    const kotak = hal.getByLabel('Cari surah atau nomor ayat');
    const tampil = () => hal.locator('.surah:visible').count();
    assert.equal(await tampil(), 114);
    assert.equal(await hal.getByText('Terakhir dibaca').isVisible(), false);
    await kotak.fill('kahfi');
    assert.equal(await tampil(), 1);
    await kotak.fill('xyz');
    await hal.getByText('Surah tidak ditemukan.').waitFor();
    await kotak.fill('67:31');
    await hal.getByText('Al-Mulk hanya sampai ayat 30.').waitFor();
    await kotak.fill('67:3');
    await hal.getByRole('link', { name: 'Buka Al-Mulk ayat 3' }).waitFor();
    await kotak.press('Enter');
    await hal.waitForURL('**/quran/67#ayat-3');
    const letak = await hal.locator('#ayat-3').evaluate((e) => [e.getBoundingClientRect().top, document.querySelector('header').offsetHeight]);
    assert.ok(letak[0] >= letak[1] - 1 && letak[0] < 200, `ayat tertutup kepala halaman: ${letak}`);
});
tambah('alquran: tandai, lanjutkan, dan bagian bacaan di jadwal laptop', { layar: LAPTOP }, async (hal) => {
    await hal.goto('/jadwal/kota-surabaya');
    assert.equal(await hal.locator('.lanjut-baca').isVisible(), false);
    await hal.goto('/quran/67');
    await hal.getByRole('button', { name: 'Tandai ayat 3', exact: true }).click();
    await hal.getByRole('button', { name: 'Terakhir dibaca ayat 3' }).waitFor();
    const arab = await hal.locator('#ayat-3 .arab').textContent();
    if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/baca-laptop.png` });
    await hal.goto('/quran');
    await hal.getByText('Al-Mulk ayat 3').waitFor();
    if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/quran-laptop.png` });
    await hal.getByRole('link', { name: /Lanjutkan/ }).click();
    await hal.waitForURL('**/quran/67#ayat-3');
    await hal.getByRole('button', { name: 'Terakhir dibaca ayat 3' }).waitFor();
    await hal.goto('/jadwal/kota-surabaya');
    await hal.getByRole('heading', { name: 'Lanjut baca Al-Mulk ayat 3' }).waitFor();
    assert.equal(await hal.locator('.lanjut-baca .arab').textContent(), arab);
    if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/jadwal-lanjut.png`, fullPage: true });
    await hal.getByRole('link', { name: 'Buka surah' }).click();
    await hal.waitForURL('**/quran/67#ayat-3');
});
tambah('alquran: arti dan ukuran huruf diingat, ayat tidak bergeser', {}, async (hal) => {
    await hal.goto('/quran/2#ayat-100');
    const ukuran = () => hal.locator('#ayat-1 .arab').evaluate((e) => getComputedStyle(e).fontSize);
    const atas = () => hal.locator('#ayat-100').evaluate(async (e) => {
        for (let i = 0; i < 8; i++) await new Promise(requestAnimationFrame); // sampai tata letak tenang
        return Math.round(e.getBoundingClientRect().top);
    });
    assert.equal(await ukuran(), '31px');
    const semula = await atas();
    await hal.getByRole('button', { name: 'Sembunyikan arti' }).click();
    assert.equal(await hal.locator('#ayat-100 .arti').isVisible(), false);
    assert.ok(Math.abs(await atas() - semula) <= 2, `bergeser ${semula} ke ${await atas()}`);
    for (let i = 0; i < 4; i++) await hal.getByRole('button', { name: 'Perbesar huruf Arab' }).click();
    assert.ok(Math.abs(await atas() - semula) <= 2, `bergeser setelah huruf dibesarkan: ${await atas()}`);
    assert.equal(await ukuran(), '43px');
    assert.equal(await hal.getByRole('button', { name: 'Perbesar huruf Arab' }).isDisabled(), true);
    await hal.reload();
    assert.equal(await ukuran(), '43px');
    assert.equal(await hal.locator('#ayat-1 .arti').isVisible(), false);
    await hal.getByRole('button', { name: 'Tampilkan arti' }).click();
    assert.equal(await hal.locator('#ayat-1 .arti').isVisible(), true);
});
tambah('alquran: penyimpanan ditolak atau rusak, halaman tetap jalan', {}, async (hal, k) => {
    await hal.goto('/quran');
    await hal.evaluate(() => { localStorage.setItem('terakhir', '2:999'); localStorage.setItem('huruf', 'x'); });
    await hal.reload();
    assert.equal(await hal.getByText('Terakhir dibaca').isVisible(), false);
    const h2 = await k.newPage();
    await h2.addInitScript(() => Object.defineProperty(window, 'localStorage', { get() { throw new Error('ditolak'); } }));
    await h2.goto('/quran/112');
    await h2.getByRole('button', { name: 'Tandai ayat 1', exact: true }).click();
    await h2.getByRole('button', { name: 'Terakhir dibaca ayat 1' }).waitFor();
});
tambah('alquran: fokus keyboard tidak tertutup menu bawah', {}, async (hal) => {
    await hal.goto('/quran');
    await hal.locator('.surah').first().focus();
    for (let i = 0; i < 20; i++) {
        await hal.keyboard.press('Tab');
        const [bawah, menu] = await hal.evaluate(() => [document.activeElement.getBoundingClientRect().bottom, document.querySelector('.menu-bawah').getBoundingClientRect().top]);
        assert.ok(bawah <= menu + 1, `baris ${i + 2} tertutup: ${bawah} > ${menu}`);
    }
});
tambah('alquran: tanpa JavaScript tetap bisa dibaca', { javaScriptEnabled: false }, async (hal) => {
    await hal.goto('/quran');
    await hal.getByRole('link', { name: /Al-Ikhlas/ }).click();
    await hal.waitForURL('**/quran/112', { waitUntil: 'load' }); // tombol disembunyikan CSS, jadi tunggu CSS-nya selesai
    assert.equal(await hal.locator('.ayat .arab').count(), 4);
    assert.equal(await hal.getByRole('button').count(), 0);
});
tambah('alquran: font Arab dari situs sendiri terpakai', {}, async (hal) => {
    await hal.goto('/quran/67');
    await hal.evaluate(() => document.fonts.ready);
    assert.equal(await hal.evaluate(() => [...document.fonts].some((f) => f.family.includes('LPMQ') && f.status === 'loaded')), true);
    if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/baca-hp.png` });
    await hal.getByRole('button', { name: 'Tandai ayat 3', exact: true }).click();
    await hal.goto('/quran');
    await hal.getByText('Al-Mulk ayat 3').waitFor();
    if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/quran-hp.png` });
    await hal.goto('/quran/1');
    if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/fatihah-hp.png`, fullPage: true });
});
/** Perantara ke server uji yang bisa diputus, supaya service worker mengalami jaringan mati sungguhan. */
/** Uji statistik: Chrome uji mengaku robot, jadi tandanya dilepas. Laporan ditangkap di halaman, tidak sampai ke server. */
const statistik = (nama, opsi, isi) => tambah(`statistik: ${nama}`, { wib: '2026-12-28T10:00:00', ...opsi }, async (hal, k) => {
    const laporan = [];
    await k.exposeFunction('catatUji', (t) => { laporan.push(JSON.parse(t)); });
    await k.addInitScript(() => {
        Object.defineProperty(Navigator.prototype, 'webdriver', { get: () => false });
        navigator.sendBeacon = (_, b) => { b.text().then((t) => window.catatUji(t)); return true; };
    });
    const sembunyi = () => hal.evaluate(async () => {
        Object.defineProperty(document, 'hidden', { get: () => true, configurable: true });
        document.dispatchEvent(new Event('visibilitychange'));
        delete document.hidden;
        await Promise.resolve();
    });
    const sampaiLapor = async (n) => { for (let i = 0; i < 50 && laporan.length < n; i++) await new Promise((r) => setTimeout(r, 50)); };
    await isi(hal, laporan, sembunyi, sampaiLapor);
});
statistik('membaca pelan dihitung pembaca, sekali per hari', {}, async (hal, laporan, sembunyi, sampaiLapor) => {
    await hal.goto('/quran/112');
    for (const n of [1, 2, 3, 4]) { // HP hanya memuat dua ayat sekaligus, jadi pembaca menggulir
        await hal.locator(`#ayat-${n}`).evaluate((a) => a.scrollIntoView({ block: 'center', behavior: 'instant' }));
        await hal.waitForTimeout(150);
        await hal.clock.runFor(5000);
    }
    await sembunyi();
    await sampaiLapor(2);
    assert.deepEqual({ j: laporan[0].j, h: laporan[0].h, b: laporan[0].b, l: laporan[0].l }, { j: 'k', h: '/quran/112', b: 1, l: 1 });
    assert.equal(laporan[1].m, 1);
    assert.equal(laporan[1].p, 1);
    assert.ok(laporan[1].a >= 3 && laporan[1].d >= 18 && laporan[1].d <= 24, JSON.stringify(laporan[1]));
    await hal.reload();
    await sampaiLapor(3);
    assert.equal(laporan.at(-1).b, 0);
});
statistik('menggulir cepat bukan membaca', {}, async (hal, laporan, sembunyi, sampaiLapor) => {
    await hal.goto('/quran/2');
    for (let i = 0; i < 20; i++) { await hal.mouse.wheel(0, 1500); await hal.waitForTimeout(60); await hal.clock.runFor(300); }
    await sembunyi();
    await sampaiLapor(2);
    assert.ok(laporan.length >= 2, 'laporan lama dibuka terkirim');
    assert.equal(laporan[1].m, 0);
    // Ayat pertama boleh terhitung, karena sempat diam di layar selama halaman dimuat.
    assert.ok(laporan[1].a <= 1 && laporan[1].d >= 6, JSON.stringify(laporan[1]));
});
statistik('layar ditinggal berhenti dihitung setelah semenit', {}, async (hal, laporan, sembunyi, sampaiLapor) => {
    await hal.goto('/quran/2');
    await hal.waitForTimeout(200);
    await hal.clock.runFor(300000);
    await sembunyi();
    await sampaiLapor(2);
    assert.ok(laporan[1].d >= 55 && laporan[1].d <= 65, JSON.stringify(laporan[1]));
});
statistik('ganti kota dihitung halaman baru', {}, async (hal, laporan, _, sampaiLapor) => {
    await hal.goto('/jadwal/kota-surabaya');
    await tunggu(hal, 'Zuhur');
    await hal.evaluate(() => window.dispatchEvent(new CustomEvent('ganti-kota', { detail: { slug: 'kota-malang', nama: 'Kota Malang' } })));
    await sampaiLapor(2);
    assert.deepEqual(laporan.filter((l) => l.j === 'k').map((l) => [l.h, l.b]), [['/jadwal/kota-surabaya', 1], ['/jadwal/kota-malang', 0]]);
});
statistik('perangkat pemilik tidak dihitung', {}, async (hal, laporan) => {
    await hal.addInitScript(() => localStorage.setItem('tanpa-statistik', '1'));
    await hal.goto('/quran/112');
    await hal.waitForTimeout(500);
    assert.deepEqual(laporan, []);
});

async function perantara() {
    const tuju = new URL(URL_DASAR);
    const keadaan = { putus: false, macet: false, rilis: '', mati: false };
    const server = http.createServer((minta, jawab) => {
        if (keadaan.putus) return minta.socket.destroy();
        if (keadaan.macet) return;
        const terus = http.request({ host: tuju.hostname, port: tuju.port, path: minta.url, method: minta.method, headers: { ...minta.headers, 'accept-encoding': 'identity' } }, (r) => {
            const potong = [];
            r.on('data', (d) => potong.push(d)).on('end', () => {
                let isi = Buffer.concat(potong);
                if (minta.url === '/sw.js' && keadaan.rilis) isi = Buffer.from(String(isi).replace(/VERSI = '\w+'/, `VERSI = '${keadaan.rilis}'`));
                if (minta.url === '/sw.js' && keadaan.mati) isi = readFileSync('resources/js/sw-mati.js'); // yang disajikan saat PWA=false
                const kepala = { ...r.headers, 'content-length': isi.length };
                delete kepala['transfer-encoding'];
                jawab.writeHead(r.statusCode, kepala).end(isi);
            });
        });
        terus.on('error', () => jawab.destroy());
        minta.pipe(terus);
    });
    await new Promise((ok) => server.listen(0, 'localhost', ok));
    return { keadaan, url: `http://localhost:${server.address().port}`, tutup: () => { server.closeAllConnections(); server.close(); } };
}
/** waitForFunction menganggap janji (Promise) sebagai benar, jadi keadaan yang asinkron ditunggu di sini. */
async function sampai(hal, fungsi, argumen, pesan) {
    const batas = performance.now() + 15000;
    while (!(await hal.evaluate(fungsi, argumen))) {
        if (performance.now() > batas) throw new Error(`tidak tercapai: ${pesan}`);
        await new Promise((ok) => setTimeout(ok, 100));
    }
}
const tersimpan = (hal, alamat) => sampai(hal, async (a) => {
    if (!navigator.serviceWorker.controller) return false;
    for (const u of a) if (!(await caches.match(u, { ignoreVary: true }))) return false;
    return true;
}, alamat, `tersimpan ${alamat}`);
const pwa = (nama, opsi, isi) => tambah(`pwa: ${nama}`, { ...opsi, serviceWorkers: 'allow' }, async (hal, k) => {
    const p = await perantara();
    try { await isi(hal, p, k); } finally { p.tutup(); }
});
pwa('jadwal kota terakhir tetap benar 40 hari kemudian tanpa jaringan', { wib: '2026-12-28T16:00:00' }, async (hal, p) => {
    await hal.goto(p.url + '/jadwal/kota-surabaya');
    await tersimpan(hal, ['/', '/luring', '/jadwal/kota-surabaya']);
    await hal.getByRole('link', { name: /Ganti kota/ }).click();
    await hal.getByRole('link', { name: 'Kota Malang' }).click();
    await hal.waitForFunction(() => document.title.includes('Malang'));
    await tersimpan(hal, ['/jadwal/kota-malang', '/data/jadwal/kota-malang/2027.json']);
    const benar = await hal.evaluate(async () => (await (await fetch('/data/jadwal/kota-malang/2027.json')).json()).jadwal['2027-02-06'][6].replace(':', '.'));
    p.keadaan.putus = true;
    await hal.clock.setSystemTime(new Date('2027-02-06T16:00:00+07:00'));
    await hal.goto(p.url + '/');
    await hal.waitForURL('**/jadwal/kota-malang');
    await tunggu(hal, 'Magrib');
    assert.equal(await hal.locator('p[x-text=jam]').textContent(), benar);
    assert.match(await hal.locator('[x-text=tanggalPendek]').innerText(), /Sabtu, 6 Feb 2027/);
    assert.equal(await suasana(hal), 'sore');
});
pwa('surah yang pernah dibuka bisa dibaca, yang belum memberi pesan', {}, async (hal, p) => {
    await hal.goto(p.url + '/quran/67');
    await tersimpan(hal, ['/quran', '/quran/67']);
    const arab = await hal.locator('#ayat-3 .arab').textContent();
    p.keadaan.putus = true;
    await hal.goto(p.url + '/quran/67#ayat-3');
    const muat = await hal.reload();
    assert.equal(muat.fromServiceWorker(), true);
    assert.equal(await hal.locator('#ayat-3 .arab').textContent(), arab);
    assert.equal(await hal.evaluate(async () => { await document.fonts.ready; return [...document.fonts].some((f) => f.family.includes('LPMQ') && f.status === 'loaded'); }), true);
    await hal.goto(p.url + '/quran');
    assert.equal(await hal.locator('.surah').count(), 114);
    await hal.goto(p.url + '/quran/36');
    await hal.getByRole('heading', { name: 'Sedang offline' }).waitFor();
    if (GAMBAR) await hal.screenshot({ path: `${GAMBAR}/luring.png` });
});
pwa('jaringan hidup selalu didahulukan, 404 tidak disimpan', {}, async (hal, p) => {
    await hal.goto(p.url + '/quran/112');
    await tersimpan(hal, ['/quran/112']);
    await hal.evaluate(async () => {
        const nama = (await caches.keys())[0];
        await (await caches.open(nama)).put('/quran/112', new Response('<h1>LAMA</h1>', { headers: { 'Content-Type': 'text/html' } }));
    });
    await hal.reload();
    await hal.getByRole('heading', { name: 'Al-Ikhlas' }).waitFor();
    assert.equal((await hal.goto(p.url + '/quran/115')).status(), 404);
    assert.equal(await hal.evaluate(async () => !!(await caches.match('/quran/115'))), false);
});
pwa('jaringan macet: simpanan tampil setelah 5 detik', {}, async (hal, p) => {
    await hal.goto(p.url + '/quran/112');
    await tersimpan(hal, ['/quran/112']);
    p.keadaan.macet = true;
    const mulai = Date.now();
    await hal.goto(p.url + '/quran/112');
    assert.ok(Date.now() - mulai < 9000);
    await hal.getByRole('heading', { name: 'Al-Ikhlas' }).waitFor();
});
pwa('rilis baru menghapus simpanan lama, surah yang pernah dibuka tetap ada', {}, async (hal, p) => {
    await hal.goto(p.url + '/quran/112');
    await tersimpan(hal, ['/quran/112']);
    p.keadaan.rilis = 'rilisbaru123';
    await hal.evaluate(async () => (await navigator.serviceWorker.ready).update());
    await sampai(hal, async () => { const n = await caches.keys(); return n.length === 1 && n[0] === 'salat-rilisbaru123'; }, null, 'simpanan lama terhapus');
    p.keadaan.putus = true;
    await hal.goto(p.url + '/quran/112');
    await hal.getByRole('heading', { name: 'Al-Ikhlas' }).waitFor();
});
pwa('saklar darurat mencabut service worker dan simpanannya', {}, async (hal, p) => {
    await hal.goto(p.url + '/quran/112');
    await tersimpan(hal, ['/quran/112']);
    p.keadaan.mati = true;
    await hal.evaluate(async () => { await (await navigator.serviceWorker.ready).update(); });
    await sampai(hal, async () => (await caches.keys()).length === 0 && !(await navigator.serviceWorker.getRegistration()), null, 'service worker tercabut');
});
pwa('Chrome menganggap web bisa dipasang', {}, async (hal, p, k) => {
    await hal.goto(p.url + '/');
    await tersimpan(hal, ['/luring']);
    const cdp = await k.newCDPSession(hal);
    const { errors } = await cdp.send('Page.getAppManifest');
    assert.deepEqual(errors, []);
    const { installabilityErrors } = await cdp.send('Page.getInstallabilityErrors');
    assert.deepEqual(installabilityErrors.filter((x) => x.errorId !== 'in-incognito'), []); // konteks uji selalu penyamaran
});
for (const lebar of [360, 390, 600, 768, 1024, 1280, 1920]) {
    tambah(`tanpa geser samping di ${lebar} px`, { wib: '2026-12-28T16:37:00', layar: { width: lebar, height: 800 } }, async (hal) => {
        for (const url of ['/jadwal/kabupaten-probolinggo', '/imsakiyah/kabupaten-probolinggo', '/tentang', '/tidak-ada', '/quran', '/quran/2', '/quran/77', '/luring']) {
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
