import Alpine from '@alpinejs/csp';
import { DIAM, Pembaca } from './pembaca.js';
import { tanggalWib } from './waktu.js';

// Tidak ada penanda pengunjung yang dikirim. "Baru hari ini" ditentukan di perangkat, dari tanggal kunjungan terakhir.
const baca = (k) => { try { return localStorage.getItem(k); } catch { return null; } };
const tulis = (k, v) => { try { localStorage.setItem(k, v); } catch { /* tidak diingat */ } };
const pertamaHariIni = (k) => {
    const hari = tanggalWib(Date.now());
    if (baca(k) === hari) return 0;
    tulis(k, hari);
    return 1;
};

const diUkur = /^\/($|quran|jadwal\/|imsakiyah|tentang)/.test(location.pathname) && document.querySelector('link[rel=canonical]');
if (location.pathname === '/statistik') tulis('tanpa-statistik', '1'); // perangkat pemilik tidak ikut dihitung
if (diUkur && !navigator.webdriver && baca('tanpa-statistik') !== '1') mulai();

function mulai() {
    const bacaan = document.getElementById('bacaan');
    const ayat = [...(bacaan?.querySelectorAll('.ayat') ?? [])];
    const kata = new Map(ayat.map((a) => [a, a.querySelector('.arab').textContent.trim().split(/\s+/).length]));
    const terlihat = new Set();
    let alamat = location.pathname;
    let pembaca;
    let sentuhan = performance.now();
    let detak = performance.now();

    const kirim = (isi) => navigator.sendBeacon?.('/statistik', new Blob([JSON.stringify(isi)], { type: 'application/json' }));
    const kunjungan = (rujukan) => {
        pembaca = new Pembaca(ayat.length);
        kirim({ j: 'k', h: alamat, b: pertamaHariIni('kunjungan'), l: Number(matchMedia('(width < 48rem)').matches), r: rujukan });
    };
    const lapor = () => {
        const beda = pembaca.ambil();
        if (beda) kirim({ j: 'b', h: alamat, ...beda, p: beda.m ? pertamaHariIni('membaca') : 0 });
    };
    const asal = () => { try { const { host } = new URL(document.referrer); return host === location.host ? null : host; } catch { return null; } };

    if (ayat.length) {
        const amati = new IntersectionObserver((e) => e.forEach(({ target, intersectionRatio, intersectionRect, rootBounds }) => {
            // Separuh ayat tampak, atau ayat panjang memenuhi separuh layar.
            const cukup = intersectionRatio >= 0.5 || intersectionRect.height >= (rootBounds?.height ?? innerHeight) / 2;
            terlihat[cukup ? 'add' : 'delete'](target);
        }), { threshold: [0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.75, 1] });
        ayat.forEach((a) => amati.observe(a));
    }

    const urutan = () => [...terlihat].map((a) => ({ ayat: Number(a.dataset.ayat), kata: kata.get(a) })).sort((x, y) => x.ayat - y.ayat);
    setInterval(() => {
        const kini = performance.now();
        const lewat = Math.min(kini - detak, 2000) / 1000; // laptop yang baru bangun dari tidur tidak menambah waktu
        detak = kini;
        if (!document.hidden && kini - sentuhan < DIAM) pembaca.detak(lewat, urutan());
    }, 1000);

    ['pointerdown', 'pointermove', 'keydown', 'scroll', 'touchmove'].forEach((n) => addEventListener(n, () => { sentuhan = performance.now(); }, { passive: true }));
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) lapor();
        else sentuhan = performance.now();
    });
    addEventListener('pagehide', lapor);
    addEventListener('pageshow', (e) => { if (e.persisted) kunjungan(null); });
    addEventListener('ganti-kota', (e) => {
        const baru = `/jadwal/${e.detail.slug}`;
        if (baru === alamat) return;
        lapor();
        alamat = baru;
        kunjungan(null);
    });
    kunjungan(asal());
}

/** Grafik di halaman statistik: angka hari yang ditunjuk tampil di atas batangnya. */
Alpine.data('grafik', () => ({
    teks: '',
    bawaan: '',
    init() { this.bawaan = this.$el.dataset.bawaan; this.teks = this.bawaan; },
    tunjuk(e) { this.teks = e.target.closest('[data-teks]')?.dataset.teks ?? this.bawaan; },
    lepas() { this.teks = this.bawaan; },
}));
