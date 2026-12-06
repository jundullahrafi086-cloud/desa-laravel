<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SuratSetting extends Model
{
    use HasFactory;

    protected $table = 'surat_settings';
    protected $guarded = ['id'];

    /**
     * Kembalikan URL logo kop surat yang valid:
     * - Jika admin mengunggah logo khusus kop surat (`img-kop-surat/...`) dan filenya ada, gunakan itu.
     * - Jika tidak (atau file lama sudah terganti), otomatis mengikuti Logo Identitas Web (`situses.logo`).
     */
    public function resolvedLogoUrl(): string
    {
        if (
            $this->logo_kop &&
            str_starts_with($this->logo_kop, 'img-kop-surat/') &&
            Storage::disk('public')->exists($this->logo_kop)
        ) {
            return asset('storage/' . $this->logo_kop);
        }

        $situs = Situs::first();
        if ($situs && $situs->logo && Storage::disk('public')->exists($situs->logo)) {
            return asset('storage/' . $situs->logo);
        }

        if ($this->logo_kop && Storage::disk('public')->exists($this->logo_kop)) {
            return asset('storage/' . $this->logo_kop);
        }

        return asset('assets/img/logo.png');
    }

    /**
     * Pastikan tabel surat_settings ada dan kembalikan konfigurasi aktif (buat default jika belum ada).
     */
    public static function getCurrent(): self
    {
        if (!Schema::hasTable('surat_settings')) {
            Schema::create('surat_settings', function (Blueprint $table) {
                $table->id();
                $table->string('logo_kop')->nullable();
                $table->string('pemerintah_kabupaten')->default('PEMERINTAH DAERAH KABUPATEN TASIKMALAYA');
                $table->string('kecamatan')->default('KECAMATAN CIAWI');
                $table->string('nama_desa')->default('DESA KERTAMUKTI');
                $table->text('alamat_kop')->nullable();
                $table->string('kontak_kop')->nullable();
                $table->text('paragraf_pembuka')->nullable();
                $table->text('paragraf_penutup')->nullable();
                $table->string('tempat_surat')->default('Kertamukti');
                $table->string('jabatan_penandatangan')->default('Kepala Desa Kertamukti');
                $table->string('nama_penandatangan')->default('SUGANDA');
                $table->string('nipd_penandatangan', 100)->nullable();
                $table->string('ttd_stempel')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('surat_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_settings', 'kontak_kop')) {
                    $table->string('kontak_kop')->nullable()->after('alamat_kop');
                }
                if (!Schema::hasColumn('surat_settings', 'nipd_penandatangan')) {
                    $table->string('nipd_penandatangan', 100)->nullable()->after('nama_penandatangan');
                }
            });
        }

        $setting = self::first();
        if (!$setting) {
            $situs  = Situs::first();

            $setting = self::create([
                'logo_kop'              => null,
                'pemerintah_kabupaten'  => 'PEMERINTAH DAERAH ' . strtoupper($situs?->kabupaten ?? 'KABUPATEN TASIKMALAYA'),
                'kecamatan'             => strtoupper($situs?->kecamatan ?? 'KECAMATAN CIAWI'),
                'nama_desa'             => strtoupper($situs?->nm_desa ?? 'DESA KERTAMUKTI'),
                'alamat_kop'            => 'Jl. Kertamukti No. 110 Desa Kertamukti Kode POS 46156',
                'kontak_kop'            => 'E-Mail : ds_kertamukti@yahoo.co.id   Website : kertamuktidesa.id',
                'paragraf_pembuka'      => 'Yang bertanda tangan di bawah ini Kepala Desa Kertamukti, Kecamatan Ciawi, Kabupaten Tasikmalaya, menerangkan dengan sebenarnya bahwa:',
                'paragraf_penutup'      => 'Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
                'tempat_surat'          => 'Kertamukti',
                'jabatan_penandatangan' => 'Kepala Desa Kertamukti',
                'nama_penandatangan'    => 'SUGANDA',
                'nipd_penandatangan'    => '19810813 32062009 0003',
                'ttd_stempel'           => null,
            ]);
        }

        return $setting;
    }
}
