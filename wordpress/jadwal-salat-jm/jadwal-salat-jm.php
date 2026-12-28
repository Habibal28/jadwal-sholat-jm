<?php
/**
 * Plugin Name: Jadwal Salat Jatim Mandiri
 * Description: Widget jadwal salat hari ini untuk 38 kota/kabupaten di Jawa Timur. Data dari salat.jatimmandiri.id. Kode pendek: [jadwal_salat kota="kota-surabaya"]
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: Jatim Mandiri
 */

defined('ABSPATH') || exit;

const JSJM_VERSI = '1.0.0';
const JSJM_SITUS = 'https://salat.jatimmandiri.id';
// Imsak tampil di rentang ini. Setelah sidang isbat, samakan dengan config/ramadan.php di situs salat.
const JSJM_RAMADAN = ['2027-02-08', '2027-03-09'];

/** Mengambil jadwal dari situs salat dan menyimpannya, supaya beranda tetap jalan walau situs salat mati. */
final class JSJM_Data
{
    private const SIMPAN_HARI = 40;
    private const KIRIM_HARI = 14;

    /** @return array<string, list<string>> tanggal => delapan jam (imsak sampai isya), mulai hari ini. Kosong kalau tidak ada data. */
    public static function hari(string $slug, ?int $kini = null): array
    {
        if (! isset(self::kota()[$slug])) {
            return [];
        }
        $kini ??= time();
        $hariIni = self::tanggal($kini);
        $simpanan = get_option("jsjm_$slug", []);
        $segar = ($simpanan['diambil'] ?? 0) > $kini - 24 * HOUR_IN_SECONDS && isset($simpanan['hari'][$hariIni]);
        if (! $segar && ! get_transient("jsjm_gagal_$slug")) {
            $baru = self::ambil($slug, $kini);
            if (isset($baru[$hariIni])) {
                $simpanan = ['diambil' => $kini, 'hari' => $baru];
                update_option("jsjm_$slug", $simpanan, false);
            } else {
                set_transient("jsjm_gagal_$slug", 1, 10 * MINUTE_IN_SECONDS);
            }
        }
        $sisa = array_filter($simpanan['hari'] ?? [], fn ($t) => $t >= $hariIni, ARRAY_FILTER_USE_KEY);

        return isset($sisa[$hariIni]) ? array_slice($sisa, 0, self::KIRIM_HARI, true) : [];
    }

    private static function tanggal(int $waktu): string
    {
        return gmdate('Y-m-d', $waktu + 7 * HOUR_IN_SECONDS); // WIB
    }

    private static function ambil(string $slug, int $kini): array
    {
        $awal = self::tanggal($kini);
        $akhir = self::tanggal($kini + self::SIMPAN_HARI * 24 * HOUR_IN_SECONDS);
        $hasil = [];
        foreach (array_unique([substr($awal, 0, 4), substr($akhir, 0, 4)]) as $tahun) {
            $r = wp_remote_get(JSJM_SITUS."/data/jadwal/$slug/$tahun.json", ['timeout' => 4]);
            if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) {
                continue;
            }
            $jadwal = json_decode(wp_remote_retrieve_body($r), true)['jadwal'] ?? null;
            foreach (is_array($jadwal) ? $jadwal : [] as $t => $jam) {
                if ($t >= $awal && $t <= $akhir && self::sah($t, $jam)) {
                    $hasil[$t] = $jam;
                }
            }
        }
        ksort($hasil);

        return $hasil;
    }

    private static function sah($tanggal, $jam): bool
    {
        return preg_match('/^\d{4}-\d\d-\d\d$/', (string) $tanggal) && is_array($jam) && array_is_list($jam) && count($jam) === 8
            && count(array_filter($jam, fn ($j) => is_string($j) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D', $j))) === 8;
    }

    /** @return array<string, string> */
    public static function kota(): array
    {
        return [
            'kabupaten-bangkalan' => 'Kabupaten Bangkalan',
            'kabupaten-banyuwangi' => 'Kabupaten Banyuwangi',
            'kabupaten-blitar' => 'Kabupaten Blitar',
            'kabupaten-bojonegoro' => 'Kabupaten Bojonegoro',
            'kabupaten-bondowoso' => 'Kabupaten Bondowoso',
            'kabupaten-gresik' => 'Kabupaten Gresik',
            'kabupaten-jember' => 'Kabupaten Jember',
            'kabupaten-jombang' => 'Kabupaten Jombang',
            'kabupaten-kediri' => 'Kabupaten Kediri',
            'kabupaten-lamongan' => 'Kabupaten Lamongan',
            'kabupaten-lumajang' => 'Kabupaten Lumajang',
            'kabupaten-madiun' => 'Kabupaten Madiun',
            'kabupaten-magetan' => 'Kabupaten Magetan',
            'kabupaten-malang' => 'Kabupaten Malang',
            'kabupaten-mojokerto' => 'Kabupaten Mojokerto',
            'kabupaten-nganjuk' => 'Kabupaten Nganjuk',
            'kabupaten-ngawi' => 'Kabupaten Ngawi',
            'kabupaten-pacitan' => 'Kabupaten Pacitan',
            'kabupaten-pamekasan' => 'Kabupaten Pamekasan',
            'kabupaten-pasuruan' => 'Kabupaten Pasuruan',
            'kabupaten-ponorogo' => 'Kabupaten Ponorogo',
            'kabupaten-probolinggo' => 'Kabupaten Probolinggo',
            'kabupaten-sampang' => 'Kabupaten Sampang',
            'kabupaten-sidoarjo' => 'Kabupaten Sidoarjo',
            'kabupaten-situbondo' => 'Kabupaten Situbondo',
            'kabupaten-sumenep' => 'Kabupaten Sumenep',
            'kabupaten-trenggalek' => 'Kabupaten Trenggalek',
            'kabupaten-tuban' => 'Kabupaten Tuban',
            'kabupaten-tulungagung' => 'Kabupaten Tulungagung',
            'kota-batu' => 'Kota Batu',
            'kota-blitar' => 'Kota Blitar',
            'kota-kediri' => 'Kota Kediri',
            'kota-madiun' => 'Kota Madiun',
            'kota-malang' => 'Kota Malang',
            'kota-mojokerto' => 'Kota Mojokerto',
            'kota-pasuruan' => 'Kota Pasuruan',
            'kota-probolinggo' => 'Kota Probolinggo',
            'kota-surabaya' => 'Kota Surabaya',
        ];
    }

    public static function kotaSah($slug): string
    {
        return is_string($slug) && isset(self::kota()[$slug]) ? $slug : 'kota-surabaya';
    }
}

function jsjm_tampil($slug): string
{
    $slug = JSJM_Data::kotaSah($slug);
    wp_enqueue_style('jsjm');
    wp_enqueue_script('jsjm');
    $data = ['pilih' => $slug, 'hari' => (object) JSJM_Data::hari($slug), 'kota' => JSJM_Data::kota(), 'rute' => rest_url('jadwal-salat-jm/v1/kota/'), 'situs' => JSJM_SITUS, 'ramadan' => JSJM_RAMADAN];

    return '<div class="jms" data-jsjm="'.esc_attr(wp_json_encode($data)).'"><a class="jms-tombol jms-polos" href="'.esc_url(JSJM_SITUS."/jadwal/$slug").'">Jadwal salat '.esc_html(JSJM_Data::kota()[$slug]).'</a></div>';
}

class JSJM_Widget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct('jsjm', 'Jadwal Salat Jatim Mandiri', ['description' => 'Jadwal salat hari ini dengan pilihan 38 kota/kabupaten.']);
    }

    public function widget($args, $instance)
    {
        echo $args['before_widget'].jsjm_tampil($instance['kota'] ?? '').$args['after_widget'];
    }

    public function form($instance)
    {
        $pilih = JSJM_Data::kotaSah($instance['kota'] ?? '');
        echo '<p><label for="'.esc_attr($this->get_field_id('kota')).'">Kota yang tampil pertama</label> <select class="widefat" id="'.esc_attr($this->get_field_id('kota')).'" name="'.esc_attr($this->get_field_name('kota')).'">';
        foreach (JSJM_Data::kota() as $slug => $nama) {
            echo '<option value="'.esc_attr($slug).'"'.selected($slug, $pilih, false).'>'.esc_html($nama).'</option>';
        }
        echo '</select></p>';
    }

    public function update($new_instance, $old_instance)
    {
        return ['kota' => JSJM_Data::kotaSah($new_instance['kota'] ?? '')];
    }
}

add_action('widgets_init', fn () => register_widget('JSJM_Widget'));
add_shortcode('jadwal_salat', fn ($atribut) => jsjm_tampil(shortcode_atts(['kota' => 'kota-surabaya'], $atribut)['kota']));
add_action('wp_enqueue_scripts', function () {
    wp_register_style('jsjm', plugins_url('widget.css', __FILE__), [], JSJM_VERSI);
    wp_register_script('jsjm', plugins_url('widget.js', __FILE__), [], JSJM_VERSI, true);
    if (is_active_widget(false, false, 'jsjm')) {
        wp_enqueue_style('jsjm'); // di kepala halaman, supaya widget tidak sempat tampil polos
    }
});
add_action('rest_api_init', fn () => register_rest_route('jadwal-salat-jm/v1', '/kota/(?P<slug>[a-z-]+)', [
    'methods' => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function ($permintaan) {
        $hari = JSJM_Data::hari((string) $permintaan['slug']);

        return $hari ? rest_ensure_response($hari) : new WP_Error('jsjm_kosong', 'Jadwal belum tersedia.', ['status' => 503]);
    },
]));
