<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class SuratTemplate extends Model
{
    use HasFactory;

    protected $table = 'surat_templates';
    protected $guarded = ['id'];
    protected static bool $initialized = false;

    /**
     * Daftar 7 template redaksi resmi bawaan untuk tiap jenis layanan surat Desa Kertamukti
     * (disesuaikan dengan contoh asli SKU & Surat Keterangan Domisili Desa Kertamukti).
     */
    public static function defaultTemplates(): array
    {
        return [
            [
                'kode_key'         => 'kk_ktp',
                'nama_layanan'     => 'Pembuatan & Pembaruan Kartu Keluarga (KK) / KTP-el',
                'judul_surat'      => 'SURAT PENGANTAR PEMBUATAN / PEMBARUAN KTP-EL & KK',
                'kode_nomor'       => '474',
                'paragraf_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, menerangkan dengan sesungguhnya bahwa:',
                'paragraf_isi'     => 'Bahwa nama tersebut di atas benar-benar merupakan penduduk Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, dan bermaksud mengurus administrasi kependudukan di Kecamatan Ciawi / Dinas Kependudukan dan Pencatatan Sipil Kabupaten Tasikmalaya dengan keperluan: "{keperluan}".',
                'paragraf_penutup' => 'Demikian surat pengantar ini dibuat dengan sebenarnya agar pihak yang berwenang dapat memberikan pelayanan administrasi kependudukan sebagaimana mestinya.',
            ],
            [
                'kode_key'         => 'sktm',
                'nama_layanan'     => 'Surat Keterangan Tidak Mampu (SKTM) Pendidikan & Kesehatan',
                'judul_surat'      => 'SURAT KETERANGAN TIDAK MAMPU (SKTM)',
                'kode_nomor'       => '460',
                'paragraf_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, menerangkan dengan sesungguhnya bahwa:',
                'paragraf_isi'     => 'Berdasarkan data dan pengamatan Pemerintah Desa Kertamukti, nama tersebut di atas adalah benar warga Desa Kertamukti yang berasal dari keluarga kurang mampu / berpenghasilan rendah. Surat keterangan ini diberikan guna melengkapi persyaratan: "{keperluan}".',
                'paragraf_penutup' => 'Demikian Surat Keterangan Tidak Mampu ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya, dan mohon kepada pihak terkait agar dapat memberikan bantuan serta keringanan yang diperlukan.',
            ],
            [
                'kode_key'         => 'sku',
                'nama_layanan'     => 'Surat Keterangan Usaha (SKU) & Pengantar NIB UMKM',
                'judul_surat'      => 'SURAT KETERANGAN USAHA',
                'kode_nomor'       => '517',
                'paragraf_pembuka' => 'Yang bertandatangan di bawah ini Kepala Desa Kertamukti Kecamatan Ciawi Kabupaten Tasikmalaya Propinsi Jawa Barat, menerangkan bahwa :',
                'paragraf_isi'     => 'Bahwa yang bersangkutan adalah benar warga Desa Kertamukti yang menjalankan usaha tersebut di atas dan surat keterangan ini dipergunakan untuk keperluan: "{keperluan}".',
                'paragraf_penutup' => 'Demikian Keterangan ini dibuat dengan sesungguhnya agar yang berwajib mengetahui dan maklum adanya.',
            ],
            [
                'kode_key'         => 'nikah',
                'nama_layanan'     => 'Surat Pengantar Nikah (Model N1 - N4)',
                'judul_surat'      => 'SURAT PENGANTAR PERKAWINAN / NIKAH',
                'kode_nomor'       => '474.2',
                'paragraf_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, menerangkan dengan sesungguhnya bahwa:',
                'paragraf_isi'     => 'Bahwa nama tersebut di atas benar merupakan warga Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, yang bermaksud mengurus kelengkapan administrasi pernikahan (Formulir Model N1 - N4) dengan keterangan / keperluan: "{keperluan}".',
                'paragraf_penutup' => 'Demikian surat pengantar nikah ini dibuat dengan sebenarnya sebagai pengantar resmi proses administrasi perkawinan di Kantor Urusan Agama (KUA) maupun instansi terkait lainnya.',
            ],
            [
                'kode_key'         => 'domisili',
                'nama_layanan'     => 'Surat Keterangan Domisili & Pindah Penduduk',
                'judul_surat'      => 'SURAT KETERANGAN DOMISILI',
                'kode_nomor'       => '474.4',
                'paragraf_pembuka' => 'Yang bertanda tangan dibawah ini Kepala Desa Kertamukti Kecamatan Ciawi Kabupaten Tasikmalaya, menerangkan dengan sesungguhnya bahwa :',
                'paragraf_isi'     => 'Adalah warga desa kami, memohon Keterangan Domisili kepada kami dalam rangka {keperluan}.',
                'paragraf_penutup' => 'Demikian keterangan ini dibuat atas dasar sebenarnya untuk dipergunakan sebagaimana mestinya.',
            ],
            [
                'kode_key'         => 'kelahiran_kematian',
                'nama_layanan'     => 'Surat Keterangan Kelahiran & Kematian',
                'judul_surat'      => 'SURAT KETERANGAN KELAHIRAN / KEMATIAN',
                'kode_nomor'       => '474.1',
                'paragraf_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, menerangkan dengan sesungguhnya bahwa berdasarkan laporan warga berikut:',
                'paragraf_isi'     => 'Surat keterangan ini diterbitkan berdasarkan laporan warga dan data kependudukan Desa Kertamukti untuk keperluan: "{keperluan}".',
                'paragraf_penutup' => 'Demikian surat keterangan ini dibuat dengan sebenarnya berdasarkan laporan warga dan data kependudukan desa untuk dapat dipergunakan sebagaimana mestinya.',
            ],
            [
                'kode_key'         => 'skck',
                'nama_layanan'     => 'Surat Pengantar SKCK',
                'judul_surat'      => 'SURAT PENGANTAR CATATAN KEPOLISIAN (SKCK)',
                'kode_nomor'       => '331',
                'paragraf_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, menerangkan dengan sesungguhnya bahwa:',
                'paragraf_isi'     => 'Bahwa berdasarkan data kependudukan dan catatan ketertiban lingkungan Desa Kertamukti, nama tersebut di atas benar warga Desa Kertamukti yang selama ini berkelakuan baik, tidak pernah tersangkut perkara tindak pidana, serta tidak sedang terlibat masalah hukum di lingkungan masyarakat. Surat pengantar ini diberikan untuk mengurus penerbitan Surat Keterangan Catatan Kepolisian (SKCK) dengan keperluan: "{keperluan}".',
                'paragraf_penutup' => 'Demikian surat pengantar SKCK ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.',
            ],
        ];
    }

    /**
     * Pastikan tabel surat_templates tersedia dan ke-7 template bawaan telah terisi.
     */
    public static function ensureDefaultsExist(): void
    {
        if (self::$initialized) {
            return;
        }
        self::$initialized = true;

        if (!Schema::hasTable('surat_templates')) {
            Schema::create('surat_templates', function (Blueprint $table) {
                $table->id();
                $table->string('kode_key', 60)->unique();
                $table->string('nama_layanan');
                $table->string('judul_surat');
                $table->string('kode_nomor', 30)->default('474');
                $table->text('paragraf_pembuka');
                $table->text('paragraf_isi');
                $table->text('paragraf_penutup');
                $table->timestamps();
            });
        }

        foreach (self::defaultTemplates() as $tpl) {
            self::firstOrCreate(
                ['kode_key' => $tpl['kode_key']],
                $tpl
            );
        }
    }

    /**
     * Deteksi kode_key surat dari teks nama jenis layanan.
     */
    public static function detectKodeKey(?string $jenisSurat): string
    {
        $lower = mb_strtolower(trim((string) $jenisSurat));
        if ($lower === '') {
            return 'umum';
        }

        $keywordMap = [
            'sktm'               => ['sktm', 'tidak mampu'],
            'sku'                => ['sku', 'usaha', 'nib', 'umkm'],
            'nikah'              => ['nikah', 'perkawinan', 'n1', 'n4'],
            'domisili'           => ['domisili', 'pindah'],
            'kelahiran_kematian' => ['kelahiran', 'kematian', 'lahir', 'meninggal'],
            'skck'               => ['skck', 'kepolisian', 'kelakuan baik'],
            'kk_ktp'             => ['kartu keluarga', 'ktp', 'kk'],
        ];

        foreach ($keywordMap as $kodeKey => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($lower, $kw)) {
                    return $kodeKey;
                }
            }
        }

        return 'umum';
    }

    /**
     * Cari template surat yang cocok berdasarkan nama jenis_surat permohonan warga.
     */
    public static function findForJenisSurat(?string $jenisSurat): ?self
    {
        self::ensureDefaultsExist();

        $jenis = trim((string) $jenisSurat);
        if ($jenis === '') {
            return null;
        }

        $exact = self::where('nama_layanan', $jenis)->first();
        if ($exact) {
            return $exact;
        }

        $kodeKey = self::detectKodeKey($jenis);
        if ($kodeKey !== 'umum') {
            return self::where('kode_key', $kodeKey)->first();
        }

        return null;
    }

    /**
     * Kembalikan array konten surat yang sudah siap tampil.
     */
    public static function resolveContent(?string $jenisSurat, ?SuratSetting $setting = null): array
    {
        $setting = $setting ?? SuratSetting::getCurrent();
        $tpl = self::findForJenisSurat($jenisSurat);
        $kodeKey = $tpl?->kode_key ?? self::detectKodeKey($jenisSurat);

        if ($tpl) {
            return [
                'kode_key'         => $kodeKey,
                'judul_surat'      => $tpl->judul_surat,
                'kode_nomor'       => $tpl->kode_nomor,
                'paragraf_pembuka' => $tpl->paragraf_pembuka,
                'paragraf_isi'     => $tpl->paragraf_isi,
                'paragraf_penutup' => $tpl->paragraf_penutup,
            ];
        }

        return [
            'kode_key'         => 'umum',
            'judul_surat'      => strtoupper($jenisSurat ?: 'SURAT KETERANGAN DESA'),
            'kode_nomor'       => '474',
            'paragraf_pembuka' => $setting->paragraf_pembuka,
            'paragraf_isi'     => 'Bahwa nama tersebut di atas benar merupakan warga Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, dan mengajukan permohonan ' . ($jenisSurat ?: 'layanan desa') . ' untuk keperluan: "{keperluan}".',
            'paragraf_penutup' => $setting->paragraf_penutup,
        ];
    }

    /**
     * Format paragraf isi menjadi HTML aman dengan {keperluan} yang ditebalkan.
     */
    public static function renderIsiHtml(string $paragrafIsi, string $keperluan): string
    {
        $safeTemplate = e($paragrafIsi);
        $safeKeperluan = '<strong>' . e($keperluan) . '</strong>';

        if (str_contains($safeTemplate, '{keperluan}')) {
            return str_replace('{keperluan}', $safeKeperluan, $safeTemplate);
        }

        return $safeTemplate . ' Keperluan: ' . $safeKeperluan . '.';
    }

    /**
     * Format tanggal YYYY-MM-DD menjadi DD-MM-YYYY atau format Indonesia.
     */
    public static function formatTanggal(?string $tanggal): string
    {
        if (!$tanggal) {
            return '-';
        }
        try {
            return Carbon::parse($tanggal)->format('d-m-Y');
        } catch (\Throwable $e) {
            return $tanggal;
        }
    }

    /**
     * Susun label-nilai ringkas dari data_tambahan untuk tampilan Admin & PDF.
     */
    public static function formatExtraSummary(?array $data): array
    {
        if (empty($data)) {
            return [];
        }

        $labels = [
            'tempat_lahir'         => 'Tempat Lahir',
            'tanggal_lahir'        => 'Tanggal Lahir',
            'jenis_kelamin'        => 'Jenis Kelamin',
            'agama'                => 'Agama',
            'status_perkawinan'    => 'Status Perkawinan',
            'pekerjaan'            => 'Pekerjaan',
            // SKU
            'bentuk_perusahaan'    => 'Bentuk Perusahaan',
            'npwp'                 => 'NPWP',
            'alamat_perusahaan'    => 'Alamat Perusahaan',
            'bidang_usaha'         => 'Bidang Usaha',
            'jenis_dagang_utama'   => 'Jenis Dagang / Jasa Utama',
            'keadaan_usaha'        => 'Keadaan Usaha Saat Ini',
            // Domisili
            'status_ktp'           => 'Status KTP-Elektronik',
            'alamat_tujuan_pindah' => 'Alamat Tujuan Pindah',
            // SKTM
            'peruntukan_sktm'      => 'Peruntukan SKTM',
            'instansi_tujuan'      => 'Sekolah / RS / Instansi Tujuan',
            'nama_orang_tua'       => 'Nama Orang Tua / Kepala Keluarga',
            'penghasilan_bulanan'  => 'Penghasilan Rata-rata / Bulan',
            // KK / KTP
            'jenis_pengurusan_kk'  => 'Jenis Pengurusan',
            'nomor_kk'             => 'Nomor KK',
            // Nikah
            'status_sebelum_nikah' => 'Status Sebelum Menikah',
            'nama_ayah'            => 'Nama Ayah Kandung',
            'nama_ibu'             => 'Nama Ibu Kandung',
            'nama_calon_pasangan'  => 'Nama Calon Pasangan',
            'kua_tujuan'           => 'KUA Tujuan',
            'rencana_tgl_nikah'    => 'Rencana Tanggal Nikah',
            // Kelahiran / Kematian
            'jenis_peristiwa'      => 'Jenis Peristiwa',
            'nama_subjek'          => 'Nama Bayi / Almarhum(ah)',
            'jk_subjek'            => 'Jenis Kelamin (Subjek)',
            'tanggal_kejadian'     => 'Tanggal Kejadian',
            'jam_kejadian'         => 'Jam Kejadian',
            'tempat_kejadian'      => 'Tempat Kejadian',
            'keterangan_peristiwa' => 'Nama Ortu / Usia & Penyebab',
            'hubungan_pelapor'     => 'Hubungan Pelapor',
            // SKCK
            'kepolisian_tujuan'    => 'Kepolisian Tujuan',
        ];

        $result = [];
        foreach ($labels as $key => $label) {
            if (isset($data[$key]) && trim((string) $data[$key]) !== '') {
                $val = $data[$key];
                if (in_array($key, ['tanggal_lahir', 'rencana_tgl_nikah', 'tanggal_kejadian'], true)) {
                    $val = self::formatTanggal($val);
                }
                $result[$label] = $val;
            }
        }

        return $result;
    }

    /**
     * Hasilkan saran Nomor Surat otomatis sesuai klasifikasi jenis surat (mengacu contoh resmi Desa Kertamukti).
     */
    public static function defaultNomorSurat(?string $jenisSurat, int $id): string
    {
        $tpl = self::findForJenisSurat($jenisSurat);
        $kode = $tpl?->kode_nomor ?: '474';
        $suffix = ($tpl && $tpl->kode_key === 'sku') ? 'Des' : 'Ds';

        return $kode . ' / ' . str_pad((string) $id, 3, '0', STR_PAD_LEFT) . ' / ' . $suffix . ' / ' . date('Y');
    }
}
