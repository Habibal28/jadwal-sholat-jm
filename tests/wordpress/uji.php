<?php

/** Menguji plugin WordPress tanpa WordPress: fungsi WordPress yang dipakai ditiru di sini. Dijalankan oleh PluginWordpressTest. */
error_reporting(E_ALL);
set_error_handler(fn ($n, $p, $f, $b) => throw new ErrorException($p, 0, $n, $f, $b));
define('ABSPATH', __DIR__);
define('HOUR_IN_SECONDS', 3600);
define('MINUTE_IN_SECONDS', 60);

$opsi = $sementara = $rute = $widget = $pendek = $aksi = $minta = [];
$sumber = fn ($url) => null;

class WP_Error { public function __construct(public $kode = '', public $pesan = '', public $data = []) {} }
class WP_Widget
{
    public $number = 1;
    public function __construct(public $id_base, public $name, public $opsi = []) {}
    public function get_field_id($n) { return "w-$n"; }
    public function get_field_name($n) { return "w[$n]"; }
}
function add_action($n, $f) { $GLOBALS['aksi'][$n][] = $f; }
function add_shortcode($n, $f) { $GLOBALS['pendek'][$n] = $f; }
function register_widget($k) { $GLOBALS['widget'][] = $k; }
function register_rest_route($ns, $r, $a) { $GLOBALS['rute'][$ns.$r] = $a; }
function __return_true() { return true; }
function get_option($n, $d = false) { return $GLOBALS['opsi'][$n] ?? $d; }
function update_option($n, $v, $muat = null) { $GLOBALS['opsi'][$n] = $v; return true; }
function get_transient($n) { return $GLOBALS['sementara'][$n] ?? false; }
function set_transient($n, $v, $l) { $GLOBALS['sementara'][$n] = $v; return true; }
function delete_transient($n) { unset($GLOBALS['sementara'][$n]); return true; }
function wp_remote_get($url, $a = []) { $GLOBALS['minta'][] = $url; return ($GLOBALS['sumber'])($url) ?? new WP_Error('mati'); }
function is_wp_error($x) { return $x instanceof WP_Error; }
function wp_remote_retrieve_response_code($r) { return $r['kode']; }
function wp_remote_retrieve_body($r) { return $r['isi']; }
function wp_json_encode($x, $f = 0) { return json_encode($x, $f); }
function esc_attr($x) { return htmlspecialchars($x, ENT_QUOTES); }
function esc_html($x) { return htmlspecialchars($x, ENT_QUOTES); }
function esc_url($x) { return htmlspecialchars($x, ENT_QUOTES); }
function rest_url($p) { return "https://contoh.test/wp-json/$p"; }
function rest_ensure_response($x) { return $x; }
function plugins_url($p, $f) { return "https://contoh.test/plugin/$p"; }
function wp_enqueue_style(...$a) {}
function wp_enqueue_script(...$a) {}
function wp_register_style(...$a) {}
function wp_register_script(...$a) {}
function is_active_widget(...$a) { return true; }
function shortcode_atts($d, $a) { return array_merge($d, array_intersect_key((array) $a, $d)); }
function selected($a, $b, $e = true) { $h = $a === $b ? ' selected' : ''; if ($e) { echo $h; } return $h; }

require dirname(__DIR__, 2).'/wordpress/jadwal-salat-jm/jadwal-salat-jm.php';

$akar = dirname(__DIR__, 2);
$hidup = function ($url) use ($akar) {
    if (! preg_match('#^https://salat\.jatimmandiri\.id/data/jadwal/([a-z-]+)/(\d{4})\.json$#', $url, $m)) return ['kode' => 404, 'isi' => ''];
    $f = "$akar/public/data/jadwal/$m[1]/$m[2].json";
    return is_file($f) ? ['kode' => 200, 'isi' => file_get_contents($f)] : ['kode' => 404, 'isi' => ''];
};
$asli = fn ($slug, $th) => json_decode(file_get_contents("$akar/public/data/jadwal/$slug/$th.json"), true)['jadwal'];
$ulang = function () { $GLOBALS['opsi'] = $GLOBALS['sementara'] = $GLOBALS['minta'] = []; };
$pada = fn ($t) => (new DateTimeImmutable($t, new DateTimeZone('Asia/Jakarta')))->getTimestamp();
$jumlah = 0;
$uji = function ($nama, $f) use (&$jumlah, $ulang) { $ulang(); $f(); $jumlah++; echo "ok $nama\n"; };
$sama = function ($a, $b, $k = '') { if ($a !== $b) throw new Exception("$k: ".var_export($a, true).' bukan '.var_export($b, true)); };

$uji('data sama persis dengan situs salat, juga melewati tahun baru', function () use (&$sumber, $hidup, $asli, $pada, $sama) {
    $GLOBALS['sumber'] = $hidup;
    $h = JSJM_Data::hari('kota-surabaya', $pada('2026-12-28 09:00'));
    $sama(array_key_first($h), '2026-12-28');
    $sama($h['2026-12-28'], $asli('kota-surabaya', 2026)['2026-12-28']);
    $sama($h['2027-01-03'], $asli('kota-surabaya', 2027)['2027-01-03']);
    $sama(count($h), 14);
});
$uji('tanggal mengikuti WIB, bukan UTC', function () use ($hidup, $pada, $sama) {
    $GLOBALS['sumber'] = $hidup;
    $sama(array_key_first(JSJM_Data::hari('kota-malang', $pada('2027-01-02 00:30'))), '2027-01-02');
});
$uji('hasil disimpan, tidak mengambil ulang di hari yang sama', function () use ($hidup, $pada, $sama) {
    $GLOBALS['sumber'] = $hidup;
    JSJM_Data::hari('kota-malang', $pada('2027-03-01 08:00'));
    $n = count($GLOBALS['minta']);
    JSJM_Data::hari('kota-malang', $pada('2027-03-01 20:00'));
    $sama(count($GLOBALS['minta']), $n);
    JSJM_Data::hari('kota-malang', $pada('2027-03-03 08:00'));
    $sama(count($GLOBALS['minta']) > $n, true, 'diperbarui setelah sehari');
});
$uji('situs salat mati: data lama tetap dipakai dan tidak dicoba terus', function () use ($hidup, $asli, $pada, $sama) {
    $GLOBALS['sumber'] = $hidup;
    JSJM_Data::hari('kota-batu', $pada('2027-03-01 08:00'));
    $GLOBALS['sumber'] = fn () => null;
    $h = JSJM_Data::hari('kota-batu', $pada('2027-03-20 08:00'));
    $sama($h['2027-03-20'], $asli('kota-batu', 2027)['2027-03-20']);
    $n = count($GLOBALS['minta']);
    JSJM_Data::hari('kota-batu', $pada('2027-03-20 08:01'));
    $sama(count($GLOBALS['minta']), $n, 'jeda setelah gagal');
});
$uji('jawaban rusak atau berisi skrip ditolak', function () use ($pada, $sama) {
    foreach (['bukan json', '{"jadwal":{"2027-03-01":["<b>","1","2","3","4","5","6","7"]}}', '{"jadwal":{"2027-03-01":["03:30"]}}', '{"jadwal":"x"}'] as $isi) {
        $GLOBALS['opsi'] = $GLOBALS['sementara'] = [];
        $GLOBALS['sumber'] = fn () => ['kode' => 200, 'isi' => $isi];
        $sama(JSJM_Data::hari('kota-batu', $pada('2027-03-01 08:00')), []);
        $sama($GLOBALS['opsi'], []);
    }
});
$uji('kota di luar daftar ditolak tanpa mengambil apa pun', function () use ($hidup, $sama) {
    $GLOBALS['sumber'] = $hidup;
    foreach (['../../etc', 'kota-jakarta', ''] as $k) $sama(JSJM_Data::hari($k), []);
    $sama($GLOBALS['minta'], []);
    $sama(count(JSJM_Data::kota()), 38);
});
$uji('daftar kota sama dengan aplikasi', function () use ($akar, $sama) {
    $sama(JSJM_Data::kota(), array_column(json_decode(file_get_contents("$akar/resources/data/kota.json"), true), 'nama', 'slug'));
});
$uji('Ramadan sama dengan pengaturan aplikasi', function () use ($akar, $sama) {
    $r = require "$akar/config/ramadan.php";
    $sama(JSJM_RAMADAN, [$r['mulai'], (new DateTimeImmutable($r['mulai']))->modify('+'.($r['jumlah_hari'] - 1).' days')->format('Y-m-d')]);
});
$uji('widget, kode pendek, dan rute terdaftar', function () use ($hidup, $sama) {
    $GLOBALS['sumber'] = $hidup;
    foreach (['widgets_init', 'rest_api_init', 'wp_enqueue_scripts'] as $a) foreach ($GLOBALS['aksi'][$a] as $f) $f();
    $sama($GLOBALS['widget'], ['JSJM_Widget']);
    $w = new JSJM_Widget;
    ob_start(); $w->widget(['before_widget' => '<section>', 'after_widget' => '</section>'], ['kota' => 'kota-malang']); $html = ob_get_clean();
    preg_match('/data-jsjm="([^"]*)"/', $html, $m);
    $sama(json_decode(html_entity_decode($m[1], ENT_QUOTES), true)['pilih'], 'kota-malang');
    $sama(str_contains($html, 'https://salat.jatimmandiri.id/jadwal/kota-malang'), true, 'tautan tanpa JavaScript');
    $sama($w->update(['kota' => '"><script>'], []), ['kota' => 'kota-surabaya']);
    $sama(str_contains($GLOBALS['pendek']['jadwal_salat'](['kota' => 'kota-batu']), 'kota-batu'), true);
    $sama(str_contains($GLOBALS['pendek']['jadwal_salat'](''), 'kota-surabaya'), true);
    ob_start(); $w->form([]); $sama(substr_count(ob_get_clean(), '<option'), 38);
});
$uji('rute memberi data atau galat', function () use ($hidup, $sama) {
    $r = array_values($GLOBALS['rute'])[0];
    $GLOBALS['sumber'] = $hidup;
    $sama(count($r['callback'](['slug' => 'kota-batu'])), 14);
    $GLOBALS['opsi'] = $GLOBALS['sementara'] = [];
    $GLOBALS['sumber'] = fn () => null;
    $sama(is_wp_error($r['callback'](['slug' => 'kota-batu'])), true);
});
echo "selesai $jumlah\n";
