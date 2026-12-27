import { besokDari } from './waktu.js';

/** Alamat yang perlu disimpan supaya jadwal satu kota tetap jalan offline, juga setelah ganti tahun. */
export function berkasKota(slug, tanggal) {
    const tahun = new Set([tanggal.slice(0, 4), besokDari(tanggal).slice(0, 4)]);
    if (tanggal.slice(5, 7) === '12') tahun.add(String(Number(tanggal.slice(0, 4)) + 1));
    return [`/jadwal/${slug}`, ...[...tahun].map((t) => `/data/jadwal/${slug}/${t}.json`)];
}

/** Meminta service worker menyimpan alamat. Diam saja kalau tidak didukung atau ditolak. */
export function simpanLuring(alamat) {
    navigator.serviceWorker?.ready.then((r) => r.active?.postMessage({ simpan: alamat })).catch(() => {});
}

export function daftarkan() {
    if (!('serviceWorker' in navigator)) return;
    const mulai = () => navigator.serviceWorker.register('/sw.js').catch(() => { /* situs tetap jalan tanpa mode offline */ });
    if (document.readyState === 'complete') mulai();
    else addEventListener('load', mulai);
}
