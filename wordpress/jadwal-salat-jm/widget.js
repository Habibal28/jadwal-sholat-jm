/* Widget jadwal salat Jatim Mandiri. Semua jam memakai WIB, apa pun zona waktu perangkatnya. */
(() => {
  const SALAT = [['subuh', 'Subuh', 1], ['zuhur', 'Zuhur', 4], ['asar', 'Asar', 5], ['magrib', 'Magrib', 6], ['isya', 'Isya', 7]];
  // Warna langit: empat titik gradien, warna tulisan, warna jembatan. Sama dengan situs salat.
  const LANGIT = { malam:['#070B22','#0D1438','#172052','#2A3775','#fff','#040717'], fajar:['#1D2557','#4A4583','#A0688F','#F5B48C','#fff','#10183A'], terbit:['#9DB9E3','#D3BFDC','#F8C3B4','#FFDDA6','#10183A','#24345F'], siang:['#6DB5E8','#93CBF0','#BCE0F6','#E6F4FB','#10183A','#22406B'], sore:['#1A2456','#4B3E78','#B4576A','#F09A62','#fff','#10183A'], petang:['#151A45','#3A2C63','#7C3B66','#C45F5B','#fff','#0A0F2B'] };
  // Matahari atau bulan: x, y, jari-jari, warna.
  const BENDA = { malam:[298,66,7,'#F6E9C8'], fajar:null, terbit:[298,72,9,'#FFF6DC'], siang:[298,67,9,'#FFE68F'], sore:[298,68,9,'#FFE2A8'], petang:null };
  const SVG = '<svg class="jms-gambar" viewBox="0 0 326 92" preserveAspectRatio="xMaxYMax slice" aria-hidden="true"><circle class="b"/><g class="j" fill="none" stroke="currentColor"><path d="M0 84H326" stroke-width="4"/><path d="M254 92V48" stroke-width="4"/><path d="M254 50L190 84M254 58L212 84M254 66L232 84M254 50L318 84M254 58L296 84M254 66L276 84" stroke-width="1"/></g></svg>';
  const KUNCI = 'jsjm-kota';
  const menit = (j) => +j.slice(0, 2) * 60 + +j.slice(3);
  const titik = (j) => j.replace(':', '.');
  const wib = () => { const d = new Date(Date.now() + 7 * 36e5); return { tgl: d.toISOString().slice(0, 10), m: d.getUTCHours() * 60 + d.getUTCMinutes() }; };
  const ingat = () => { try { return localStorage.getItem(KUNCI); } catch { return null; } };
  const simpan = (k) => { try { localStorage.setItem(KUNCI, k); } catch { /* penyimpanan ditolak: pilihan tidak diingat */ } };

  async function pasang(el) {
    const { pilih, hari, kota, rute, situs, ramadan } = JSON.parse(el.dataset.jsjm);
    const data = { [pilih]: hari };
    let aktif = pilih, pesan = '';
    const ada = (k) => Boolean(data[k]?.[wib().tgl]);
    const muat = async (k) => {
      if (ada(k)) return true;
      try {
        const r = await fetch(rute + k);
        if (r.ok) data[k] = await r.json();
      } catch { /* jaringan putus */ }
      return ada(k);
    };
    const dulu = ingat();
    if (dulu && Object.hasOwn(kota, dulu) && await muat(dulu)) aktif = dulu;
    if (!await muat(aktif)) return; // tautan biasa dari server tetap tampil

    el.innerHTML = `<div class="jms-langit">${SVG}<div class="jms-kiri"><p class="jms-nama">Jadwal Salat</p><p class="jms-berikut"></p><p class="jms-sisa"></p></div><select aria-label="Pilih kota"></select></div><ul class="jms-daftar"></ul><div class="jms-kaki"><span class="jms-tanggal" role="status"></span><a class="jms-tombol">Jadwal lengkap</a></div>`;
    const q = (s) => el.querySelector(s), daftar = q('select');
    for (const [k, n] of Object.entries(kota)) daftar.add(new Option(n.replace('Kabupaten', 'Kab.'), k));
    daftar.value = aktif;

    const gambar = () => {
      const { tgl, m } = wib(), jam = data[aktif][tgl];
      if (!jam) { muat(aktif).then((ok) => ok && gambar()); return; }
      const w = Object.fromEntries(SALAT.map(([k, , i]) => [k, menit(jam[i])])), terbit = menit(jam[2]);
      const b = SALAT.find(([k]) => w[k] > m);
      const besok = data[aktif][new Date(Date.parse(tgl) + 864e5).toISOString().slice(0, 10)] ?? jam;
      const sisa = b ? w[b[0]] - m : 1440 - m + menit(besok[1]);
      const s = m < w.subuh || m >= w.isya ? 'malam' : m < terbit ? 'fajar' : m < terbit + 60 ? 'terbit' : m < w.asar ? 'siang' : m < w.magrib ? 'sore' : 'petang';
      ['--l1', '--l2', '--l3', '--l4', '--tinta'].forEach((v, i) => el.style.setProperty(v, LANGIT[s][i]));
      q('.j').style.color = LANGIT[s][5];
      const c = q('.b');
      c.style.display = BENDA[s] ? '' : 'none';
      BENDA[s]?.forEach((v, i) => c.setAttribute(['cx', 'cy', 'r', 'fill'][i], v));
      q('.jms-berikut').textContent = b ? `${b[1]} ${titik(jam[b[2]])}` : `Subuh ${titik(besok[1])}`;
      q('.jms-sisa').textContent = [sisa >= 60 && `${Math.floor(sisa / 60)} jam`, sisa % 60 && `${sisa % 60} menit`].filter(Boolean).join(' ') + ' lagi';
      const puasa = tgl >= ramadan[0] && tgl <= ramadan[1];
      const tampil = puasa ? [['imsak', 'Imsak', 0], ...SALAT] : SALAT;
      q('.jms-daftar').style.gridTemplateColumns = `repeat(${tampil.length}, 1fr)`;
      q('.jms-daftar').replaceChildren(...tampil.map(([k, n, i]) => {
        const li = document.createElement('li');
        li.className = k === b?.[0] ? 'berikut' : menit(jam[i]) <= m ? 'lewat' : '';
        for (const t of [n, titik(jam[i])]) li.append(Object.assign(document.createElement('span'), { textContent: t }));
        return li;
      }));
      const tanggal = pesan || `${new Date(tgl + 'T00:00Z').toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric', timeZone: 'UTC' })} · Kemenag`;
      if (q('.jms-tanggal').textContent !== tanggal) q('.jms-tanggal').textContent = tanggal;
      q('.jms-tombol').href = `${situs}/jadwal/${aktif}`;
    };
    daftar.addEventListener('change', async () => {
      const k = daftar.value, ok = await muat(k);
      if (daftar.value !== k) return; // sudah ganti lagi sebelum selesai
      pesan = ok ? '' : 'Kota itu belum bisa dimuat';
      if (ok) { aktif = k; simpan(k); } else daftar.value = aktif;
      gambar();
    });
    gambar();
    setInterval(gambar, 10000);
  }
  document.querySelectorAll('[data-jsjm]').forEach(pasang);
})();
