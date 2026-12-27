// Logika waktu murni, tanpa DOM. Semua hitungan memakai WIB (UTC+7), apa pun zona waktu perangkat.
// Padanannya di server: app/Jadwal/Waktu.php. Keduanya diuji dengan tests/fixtures/waktu.json.

export const SALAT = ['Subuh', 'Terbit', 'Zuhur', 'Asar', 'Magrib', 'Isya'];
export const LETAK = [1, 2, 4, 5, 6, 7]; // letak enam waktu di atas dalam kolom data

const MENIT = 60000;
const JAM = 60 * MENIT;
const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

export const tanggalWib = (ms) => new Date(ms + 7 * JAM).toISOString().slice(0, 10);
export const saat = (tanggal, jam) => Date.parse(`${tanggal}T${jam}:00+07:00`);
export const besokDari = (tanggal) => tanggalWib(saat(tanggal, '12:00') + 24 * JAM);
export const titik = (jam) => jam.replace(':', '.');

export function panjang(tanggal) {
    const d = new Date(`${tanggal}T00:00:00Z`);
    return `${HARI[d.getUTCDay()]}, ${d.getUTCDate()} ${BULAN[d.getUTCMonth()]} ${d.getUTCFullYear()}`;
}

export function pendek(tanggal) {
    const [hari, tgl, bulan, tahun] = panjang(tanggal).split(' ');
    return `${hari} ${tgl} ${bulan.slice(0, 3)} ${tahun}`;
}

export function sisa(ms) {
    if (ms < MENIT) return 'kurang dari 1 menit lagi';
    const total = Math.ceil(ms / MENIT);
    const jam = Math.floor(total / 60);
    const menit = total % 60;
    return [jam && `${jam} jam`, menit && `${menit} menit`, 'lagi'].filter(Boolean).join(' ');
}

export function suasana(waktu, tanggal, ms) {
    const [subuh, terbit, , asar, magrib, isya] = LETAK.map((i) => saat(tanggal, waktu[i]));
    if (ms < subuh || ms >= isya) return 'malam';
    if (ms < terbit) return 'fajar';
    if (ms < terbit + JAM) return 'terbit';
    if (ms < asar) return 'siang';
    return ms < magrib ? 'sore' : 'petang';
}

/** Letak matahari di busur: 0 saat Terbit, 1 saat Magrib. */
export function letakMatahari(waktu, tanggal, ms) {
    const terbit = saat(tanggal, waktu[2]);
    const t = (ms - terbit) / (saat(tanggal, waktu[6]) - terbit);
    return Math.round(Math.min(1, Math.max(0, t)) * 1000) / 1000;
}

/** hari: { 'YYYY-MM-DD': [imsak, subuh, terbit, dhuha, zuhur, asar, magrib, isya] } */
export function hitung(hari, ms) {
    const tanggal = tanggalWib(ms);
    const besok = besokDari(tanggal);
    const dasar = { tanggal, besok, ada: false, baris: [], berikut: null, suasana: null };
    if (!hari[tanggal]) return dasar;

    const jam = LETAK.map((i) => hari[tanggal][i]);
    const indeks = jam.findIndex((j) => ms < saat(tanggal, j));
    let berikut = null;
    if (indeks >= 0) berikut = { indeks, nama: SALAT[indeks], jam: jam[indeks], tanggal };
    else if (hari[besok]) berikut = { indeks: 0, nama: 'Subuh', jam: hari[besok][1], tanggal: besok };
    if (berikut) berikut.sisa = sisa(saat(berikut.tanggal, berikut.jam) - ms);

    const baris = jam.map((j, i) => {
        const aktif = berikut?.indeks === i;
        const esok = aktif && berikut.tanggal === besok;
        return {
            nama: SALAT[i] + (esok ? ' besok' : ''),
            jam: esok ? berikut.jam : j,
            keadaan: aktif ? 'berikut' : indeks < 0 || i < indeks ? 'lewat' : 'nanti',
        };
    });
    return { ...dasar, ada: true, baris, berikut, suasana: suasana(hari[tanggal], tanggal, ms) };
}

export function pesanWhatsApp(nama, h, url) {
    const isi = [`Jadwal salat ${nama}`, panjang(h.tanggal), '', ...h.baris.map((b) => `${b.nama} ${titik(b.jam)}`), '', url];
    return `https://wa.me/?text=${encodeURIComponent(isi.join('\n'))}`;
}
