// Menentukan apakah sebuah halaman benar-benar dibaca. Murni, tanpa DOM.

export const DIAM = 60000; // tanpa sentuhan selama ini, pengunjung dianggap pergi
const PER_KATA = 0.25; // detik, setara membaca cepat
const MINIMAL_AYAT = 3;

/** Detik yang harus dihabiskan di sebuah ayat supaya dianggap dibaca. */
export const jatah = (kata) => Math.min(15, Math.max(2, kata * PER_KATA));

export class Pembaca {
    constructor(jumlahAyat) {
        this.jumlahAyat = jumlahAyat;
        this.detik = 0;
        this.waktu = new Map();
        this.selesai = new Set();
        this.terkirim = { d: 0, a: 0, m: 0 };
    }

    /** Waktu diberikan ke ayat teratas yang belum selesai, jadi satu detik tidak dihitung untuk banyak ayat. */
    detak(detik, terlihat) {
        this.detik += detik;
        const kini = terlihat.find(({ ayat }) => !this.selesai.has(ayat));
        if (!kini) return;
        const total = (this.waktu.get(kini.ayat) ?? 0) + detik;
        this.waktu.set(kini.ayat, total);
        if (total >= jatah(kini.kata)) this.selesai.add(kini.ayat);
    }

    get ayat() { return this.selesai.size; }
    get membaca() { return this.jumlahAyat > 0 && this.ayat >= Math.min(MINIMAL_AYAT, this.jumlahAyat); }

    /** Tambahan sejak laporan terakhir, atau null kalau tidak ada. */
    ambil() {
        const kini = { d: Math.round(this.detik), a: this.ayat, m: Number(this.membaca) };
        const beda = Object.fromEntries(Object.entries(kini).map(([k, v]) => [k, v - this.terkirim[k]]));
        this.terkirim = kini;
        return beda.d || beda.a || beda.m ? beda : null;
    }
}
