(function (d) {
    var e = d.documentElement, isi = d.getElementById('awal'), a = isi && JSON.parse(isi.textContent);
    e.classList.add('js');
    if (!a) return;
    try {
        var k = localStorage.getItem('kota');
        if (a.ingat && k && k !== a.kota && /^(kota|kabupaten)-[a-z]+$/.test(k)) return location.replace(a.dasar + k);
    } catch (_) {}
    if (!a.hari) return;
    var t = new Date(Date.now() + 252e5).toISOString(), j = t.slice(11, 16), w = a.hari[a.kota][t.slice(0, 10)];
    var coba = e.hasAttribute('data-uji') && new URLSearchParams(location.search).get('suasana');
    if (!w) return coba && e.setAttribute('data-suasana', coba);
    var p = w[2].split(':'), pagi = ('0' + (+p[0] + 1)).slice(-2) + ':' + p[1];
    e.setAttribute('data-suasana', coba || (j < w[1] || j >= w[7] ? 'malam' : j < w[2] ? 'fajar' : j < pagi ? 'terbit' : j < w[5] ? 'siang' : j < w[6] ? 'sore' : 'petang'));
})(document);
