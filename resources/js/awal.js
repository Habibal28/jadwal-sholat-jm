(function (d) {
    var e = d.documentElement, isi = d.getElementById('awal'), a = isi && JSON.parse(isi.textContent);
    e.classList.add('js');
    try {
        var h = +localStorage.getItem('huruf');
        if (h >= 25 && h <= 43) e.style.setProperty('--ayat', h + 'px');
        if (localStorage.getItem('arti') === '0') e.classList.add('tanpa-arti');
        if (localStorage.getItem('terakhir')) e.classList.add('ada-terakhir');
    } catch (_) {}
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
    var m = function (x) { x = x.split(':'); return x[0] * 60 + +x[1]; };
    if (!coba) e.style.setProperty('--t', Math.min(1, Math.max(0, (m(j) - m(w[2])) / (m(w[6]) - m(w[2])))).toFixed(3));
    e.setAttribute('data-suasana', coba || (j < w[1] || j >= w[7] ? 'malam' : j < w[2] ? 'fajar' : j < pagi ? 'terbit' : j < w[5] ? 'siang' : j < w[6] ? 'sore' : 'petang'));
})(document);
