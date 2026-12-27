import Alpine from '@alpinejs/csp';
import { UKURAN, bacaPenanda, cocok, rujukan, ukuranBaru } from './quran.js';

const ambil = (k) => { try { return localStorage.getItem(k); } catch { return null; } };
const simpan = (k, v) => { try { localStorage.setItem(k, v); } catch { /* tidak diingat, halaman tetap jalan */ } };
const html = document.documentElement;

Alpine.data('daftarSurah', () => ({
    cari: '',
    pesan: '',
    labelTujuan: '',
    tujuan: null,
    salah: false,
    namaTerakhir: '',
    urlTerakhir: '/quran',
    baris: [],

    init() {
        this.baris = [...this.$refs.daftar.children].map((li) => ({
            li, nomor: Number(li.dataset.nomor), nama: li.dataset.nama, alias: li.dataset.alias, jumlah: Number(li.dataset.jumlah),
        }));
        this.terakhir();
        addEventListener('pageshow', () => { this.terakhir(); this.saring(); });
    },

    terakhir() {
        const p = bacaPenanda(ambil('terakhir'));
        const s = p && this.baris[p.surah - 1];
        const ada = !!s && p.ayat <= s.jumlah;
        html.classList.toggle('ada-terakhir', ada);
        if (!ada) return;
        this.namaTerakhir = `${s.nama} ayat ${p.ayat}`;
        this.urlTerakhir = `/quran/${p.surah}#ayat-${p.ayat}`;
    },

    saring() {
        const r = rujukan(this.cari);
        const s = r && this.baris[r.surah - 1];
        const sah = !!s && r.ayat >= 1 && r.ayat <= s.jumlah;
        let ada = 0;
        this.baris.forEach((b) => {
            const tampil = r ? b === s : cocok(this.cari, b);
            b.li.hidden = !tampil;
            ada += tampil;
        });
        this.tujuan = sah ? `/quran/${r.surah}#ayat-${r.ayat}` : null;
        this.salah = !ada || (!!r && !sah);
        if (sah) this.labelTujuan = `Buka ${s.nama} ayat ${r.ayat}`;
        else if (s) this.pesan = `${s.nama} hanya sampai ayat ${s.jumlah}.`;
        else this.pesan = 'Surah tidak ditemukan. Coba ejaan lain atau ketik nomor surahnya.';
    },

    /** Enter membuka ayat, atau surah pertama yang cocok. */
    buka() {
        this.saring();
        const pertama = this.cari.trim() && !this.salah && this.baris.find((b) => !b.li.hidden);
        if (this.tujuan) location.assign(this.tujuan);
        else if (pertama) location.assign(`/quran/${pertama.nomor}`);
    },
}));

Alpine.data('kendaliBaca', () => ({
    arti: !html.classList.contains('tanpa-arti'),
    ukuran: 31,
    pengumuman: '',

    init() {
        const lama = Number(ambil('huruf'));
        this.ukuran = UKURAN.includes(lama) ? lama : matchMedia('(width >= 48rem)').matches ? 34 : 31;
        const isi = document.getElementById('bacaan');
        const p = bacaPenanda(ambil('terakhir'));
        if (p && p.surah === Number(isi.dataset.surah)) this.tampilkanTanda(isi, p.ayat);
        isi.addEventListener('click', (e) => {
            const ayat = e.target.closest('.tandai')?.closest('[data-ayat]').dataset.ayat;
            if (!ayat) return;
            simpan('terakhir', `${isi.dataset.surah}:${ayat}`);
            this.tampilkanTanda(isi, Number(ayat));
            this.pengumuman = `Ayat ${ayat} ditandai`;
        });
    },

    tampilkanTanda(isi, ayat) {
        isi.querySelectorAll('.tandai').forEach((t) => {
            const n = t.closest('[data-ayat]').dataset.ayat;
            t.textContent = Number(n) === ayat ? 'Terakhir dibaca' : 'Tandai';
            t.setAttribute('aria-label', `${t.textContent} ayat ${n}`);
        });
    },

    /** Mengubah tampilan tanpa menggeser ayat yang sedang dibaca. */
    tetap(ubah) {
        const acuan = [...document.querySelectorAll('.ayat')].find((a) => a.getBoundingClientRect().bottom > 130); // 130: di bawah kepala halaman
        const letak = acuan?.getBoundingClientRect().top;
        const mulaiDariAtas = scrollY === 0;
        ubah();
        if (!acuan || mulaiDariAtas) return;
        // Tinggi ayat di luar layar baru pasti setelah digambar, jadi letaknya dibetulkan lagi di beberapa bingkai berikutnya.
        let sisa = 4;
        const betulkan = () => {
            const geser = acuan.getBoundingClientRect().top - letak;
            if (Math.abs(geser) >= 1) scrollBy({ top: geser, behavior: 'instant' });
            if (sisa--) requestAnimationFrame(betulkan);
        };
        betulkan();
    },

    gantiArti() {
        this.arti = !this.arti;
        this.tetap(() => html.classList.toggle('tanpa-arti', !this.arti));
        simpan('arti', this.arti ? '1' : '0');
    },

    ubahUkuran(arah) {
        this.ukuran = ukuranBaru(this.ukuran, arah);
        this.tetap(() => html.style.setProperty('--ayat', `${this.ukuran}px`));
        simpan('huruf', this.ukuran);
        this.pengumuman = `Ukuran huruf ${this.ukuran}`;
    },
    perkecil() { this.ubahUkuran(-1); },
    perbesar() { this.ubahUkuran(1); },
    get terkecil() { return this.ukuran === UKURAN[0]; },
    get terbesar() { return this.ukuran === UKURAN.at(-1); },
    get labelArti() { return this.arti ? 'Sembunyikan arti' : 'Tampilkan arti'; },
}));

/** "Lanjut baca" di halaman jadwal, hanya di layar lebar dan kalau ada ayat yang ditandai. */
Alpine.data('lanjutBaca', () => ({
    ada: false,
    judul: '',
    arab: '',
    arti: '',
    url: '/quran',

    async init() {
        const p = bacaPenanda(ambil('terakhir'));
        if (!p || !matchMedia('(width >= 48rem)').matches) return;
        try {
            const r = await fetch(`/quran/${p.surah}/${p.ayat}.json`);
            if (!r.ok) return;
            const a = await r.json();
            this.judul = `Lanjut baca ${a.nama} ayat ${a.ayat}`;
            this.arab = a.arab;
            this.arti = a.arti ?? '';
            this.url = `/quran/${a.surah}#ayat-${a.ayat}`;
            this.ada = true;
        } catch { /* bagian ini tetap tersembunyi */ }
    },
}));
