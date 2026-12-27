/** Logika Alquran tanpa browser, supaya bisa diuji sendiri. */

export const UKURAN = [25, 28, 31, 34, 37, 40, 43];

/** Ukuran huruf berikutnya, naik (1) atau turun (-1), tidak keluar dari batas. */
export function ukuranBaru(kini, arah) {
    const i = UKURAN.indexOf(kini);
    return UKURAN[Math.min(UKURAN.length - 1, Math.max(0, (i < 0 ? 2 : i) + arah))];
}

/** Menyamakan ejaan: "At-Tawbah", "at taubah", dan "Attaubah" menjadi kunci yang sama. */
export function kunci(nama) {
    return nama.toLowerCase().normalize('NFD').replace(/[^a-z]/g, '')
        .replace(/sh/g, 'sy').replace(/th|ts/g, 's').replace(/dh|dz|zh/g, 'z').replace(/gh/g, 'g')
        .replace(/aw/g, 'au').replace(/ay(?![aiu])/g, 'ai').replace(/(.)\1+/g, '$1');
}

/** Tanpa kata sandang di depan, misalnya "al" atau "asy". */
const pokok = (k) => k.replace(/^(al|asy|as|at|an|ar|az|ad)(?=.{3})/, '');

export function cocok(cari, surah) {
    const teks = cari.trim();
    if (teks === '') return true;
    if (/^\d+$/.test(teks)) return String(surah.nomor).startsWith(String(Number(teks)));
    const q = kunci(teks);
    if (!q) return false;
    return [surah.nama, surah.alias].some((n) => {
        const k = kunci(n);
        return k.includes(q) || (pokok(k).length > 3 && pokok(q).startsWith(pokok(k))); // "kahfi" untuk Al-Kahf
    });
}

/** "67:3" menjadi {surah: 67, ayat: 3}. Selain itu null. */
export function rujukan(cari) {
    const m = cari.trim().match(/^(\d{1,3})\s*[:.]\s*(\d{1,3})$/);
    return m && { surah: Number(m[1]), ayat: Number(m[2]) };
}

/** Penanda dari penyimpanan perangkat. Isi yang rusak dianggap tidak ada. */
export function bacaPenanda(teks) {
    const m = /^(\d{1,3}):(\d{1,3})$/.exec(teks ?? '');
    const p = m && { surah: Number(m[1]), ayat: Number(m[2]) };
    return p && p.surah >= 1 && p.surah <= 114 && p.ayat >= 1 && p.ayat <= 286 ? p : null;
}
