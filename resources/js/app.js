import Alpine from '@alpinejs/csp';
import { hitung, letakMatahari, panjang, pendek, pesanWhatsApp, tanggalWib, besokDari, titik, LETAK } from './waktu.js';

import './quran-halaman.js';
import './statistik.js';
import { berkasKota, daftarkan, simpanLuring } from './luring.js';

const awal = JSON.parse(document.getElementById('awal')?.textContent ?? '{}');
const simpanKota = (slug) => { try { localStorage.setItem('kota', slug); } catch { /* tidak diingat, halaman tetap jalan */ } };
if (awal.kota && !awal.ingat) simpanKota(awal.kota);

daftarkan();
if (awal.hari && !awal.ingat) simpanLuring(berkasKota(awal.kota, tanggalWib(Date.now())));
else simpanLuring([location.pathname, ...(awal.hari ? berkasKota(awal.kota, tanggalWib(Date.now())) : [])]);

class TidakAda extends Error {}

/** Mengambil jadwal setahun. Isinya diperiksa supaya jam kota atau tahun lain tidak pernah tampil. */
const berkas = new Map();
function ambilTahun(slug, tahun) {
    const url = `/data/jadwal/${slug}/${tahun}.json`;
    if (!berkas.has(url)) {
        const janji = fetch(url).then(async (r) => {
            if (r.status === 404) throw new TidakAda();
            if (!r.ok) throw new Error(`HTTP ${r.status}`);
            const isi = await r.json();
            if (isi.kota !== slug || isi.tahun !== Number(tahun)) throw new TidakAda();
            return isi.jadwal;
        });
        janji.catch((e) => { if (!(e instanceof TidakAda)) berkas.delete(url); });
        berkas.set(url, janji);
    }
    return berkas.get(url);
}

async function ambilDuaHari(slug, tanggal) {
    const hasil = {};
    for (const t of [tanggal, besokDari(tanggal)]) {
        try {
            const w = (await ambilTahun(slug, t.slice(0, 4)))[t];
            if (w) hasil[t] = w;
        } catch (e) {
            if (!(e instanceof TidakAda)) throw e;
        }
    }
    return hasil;
}

Alpine.data('jadwal', () => ({
    slug: awal.kota,
    nama: awal.nama,
    hari: awal.hari,
    h: { baris: [], berikut: null },
    lain: [],
    gagal: false,
    memuat: false,
    sudah: [], // kota dan tanggal yang datanya sudah dipastikan
    luring: !navigator.onLine,
    pengumuman: '',
    jeda: null,
    permintaan: 0,
    tujuan: null,

    init() {
        this.segarkan();
        const bangun = () => { if (!document.hidden) this.segarkan(); };
        document.addEventListener('visibilitychange', bangun);
        addEventListener('pageshow', bangun);
        addEventListener('online', () => { this.luring = false; bangun(); });
        addEventListener('offline', () => { this.luring = true; });
        addEventListener('popstate', () => this.dariUrl());
    },

    segarkan() {
        clearTimeout(this.jeda);
        const kini = Date.now();
        const tanggal = tanggalWib(kini);
        const h = hitung(this.hari[this.slug] ?? {}, kini);
        const lama = this.h.berikut?.nama;
        this.h = h;
        this.lain = awal.lain.filter(([s]) => s !== this.slug).slice(0, 3).map(([s, nama]) => {
            const w = h.berikut && this.hari[s]?.[h.berikut.tanggal];
            return { nama, jam: w ? titik(w[LETAK[h.berikut.indeks]]) : '–' };
        });
        const html = document.documentElement;
        if (h.suasana && !(html.hasAttribute('data-uji') && location.search.includes('suasana='))) {
            html.dataset.suasana = h.suasana;
            html.style.setProperty('--t', letakMatahari(this.hari[this.slug][tanggal], tanggal, kini));
        }
        if (lama && h.berikut && lama !== h.berikut.nama) this.pengumuman = `Berikutnya ${h.berikut.nama} pukul ${titik(h.berikut.jam)}`;
        // Tepat saat menit berganti.
        this.jeda = setTimeout(() => this.segarkan(), 60000 - (kini % 60000) + 20);
        this.lengkapi(tanggal);
    },

    /** Halaman dari cache atau tab lama: jadwal hari ini atau besok belum ada, jadi diambil. */
    async lengkapi(tanggal) {
        if (this.memuat) return;
        const slug = this.slug;
        const besok = besokDari(tanggal);
        const perlu = (s) => !(this.hari[s]?.[tanggal] && this.hari[s]?.[besok]) && !this.sudah.includes(s + tanggal);
        const lain = awal.lain.map(([s]) => s).filter((s) => s !== slug && perlu(s));
        const utama = perlu(slug);
        if (!utama && !lain.length) return;
        this.memuat = true;
        if (utama) {
            try {
                await this.ambil(slug, tanggal);
                this.gagal = false;
                this.segarkan();
            } catch {
                this.gagal = true; // dicoba lagi pada menit berikutnya
            }
        }
        const hasil = await Promise.allSettled(lain.map((s) => this.ambil(s, tanggal)));
        this.memuat = false;
        if (hasil.some((r) => r.status === 'fulfilled')) this.segarkan();
    },

    async ambil(slug, tanggal) {
        this.hari[slug] = await ambilDuaHari(slug, tanggal);
        this.sudah.push(slug + tanggal);
    },

    pilih(e) { this.ganti(e.detail.slug, e.detail.nama, true); },

    async ganti(slug, nama, catat) {
        const nomor = ++this.permintaan;
        this.tujuan = { slug, nama, catat };
        const tanggal = tanggalWib(Date.now());
        try {
            await this.ambil(slug, tanggal);
            if (nomor !== this.permintaan) return; // sudah memilih kota lain
        } catch {
            if (nomor === this.permintaan) this.gagal = true;
            return;
        }
        this.gagal = false;
        this.tujuan = null;
        this.slug = slug;
        this.nama = nama;
        simpanLuring(berkasKota(slug, tanggal));
        if (catat) history.pushState(null, '', awal.dasar + slug);
        simpanKota(slug);
        document.title = `Jadwal Salat ${nama} Hari Ini`;
        document.querySelector('link[rel=canonical]').href = location.origin + awal.dasar + slug;
        this.segarkan();
        this.pengumuman = `Jadwal ${nama} ditampilkan`;
    },

    cobaLagi() {
        this.gagal = false;
        if (this.tujuan) this.ganti(this.tujuan.slug, this.tujuan.nama, this.tujuan.catat);
        else this.segarkan();
    },

    dariUrl() {
        const slug = location.pathname.startsWith(awal.dasar) ? location.pathname.slice(awal.dasar.length) : awal.kota;
        const tautan = document.querySelector(`[data-kota="${CSS.escape(slug)}"]`);
        if (tautan && slug !== this.slug) this.ganti(slug, tautan.dataset.nama, false);
    },

    get judul() {
        if (this.h.berikut) return `${this.h.berikut.nama} ${this.h.berikut.sisa}`;
        const tahun = (this.h.ada ? this.h.besok : this.h.tanggal)?.slice(0, 4);
        return this.sudah.includes(this.slug + this.h.tanggal) ? `Jadwal tahun ${tahun} belum tersedia.` : 'Memuat jadwal';
    },
    get jam() { return this.h.berikut ? titik(this.h.berikut.jam) : ''; },
    get tanggalPanjang() { return panjang(this.h.tanggal); },
    get tanggalPendek() { return pendek(this.h.tanggal); },
    get judulLain() { return `${this.h.berikut?.nama ?? 'Jadwal'} di kota lain`; },
    get adaBerikut() { return !!this.h.berikut; },
    get wa() { return pesanWhatsApp(this.nama, this.h, `${location.origin}/jadwal/${this.slug}`); },
    get ics() { return `/jadwal/${this.slug}/pengingat.ics`; },
    get urlImsakiyah() { return `/imsakiyah/${this.slug}`; },
    namaBaris(i) { return this.h.baris[i]?.nama; },
    jamBaris(i) { return titik(this.h.baris[i]?.jam ?? ''); },
    keadaan(i) { return this.h.baris[i]?.keadaan; },
}));

const polos = (s) => s.toLowerCase().replace(/[^a-z]/g, '');

Alpine.data('pilihKota', () => ({
    cari: '',
    kosong: false,
    buka(e) {
        e.preventDefault();
        this.cari = '';
        this.saring();
        const kota = location.pathname.split('/')[2] ?? awal.kota;
        this.$refs.daftar.querySelectorAll('a').forEach((a) => {
            if (a.dataset.kota === kota) a.setAttribute('aria-current', 'true');
            else a.removeAttribute('aria-current');
        });
        this.$refs.dialog.showModal();
        this.$refs.cari.focus();
    },
    tutup(e) { e?.preventDefault(); this.$refs.dialog.close(); },
    tutupDiLuar(e) { if (e.target === this.$refs.dialog) this.tutup(); },
    saring() {
        const q = polos(this.cari);
        let ada = 0;
        this.$refs.daftar.querySelectorAll('li').forEach((li) => {
            const cocok = polos(li.textContent).includes(q);
            li.hidden = !cocok;
            ada += cocok;
        });
        this.kosong = !ada;
    },
    pilih(e) {
        const a = e.target.closest('a[data-kota]');
        if (!a || e.ctrlKey || e.metaKey || e.shiftKey) return;
        if (awal.dasar !== '/jadwal/') return simpanKota(a.dataset.kota);
        e.preventDefault();
        this.tutup();
        this.$dispatch('ganti-kota', { slug: a.dataset.kota, nama: a.dataset.nama });
    },
}));

const barisHariIni = document.querySelector(`[data-tanggal="${tanggalWib(Date.now())}"]`);
if (barisHariIni) {
    barisHariIni.dataset.hariIni = '';
    barisHariIni.setAttribute('aria-current', 'date');
}

Alpine.start();
