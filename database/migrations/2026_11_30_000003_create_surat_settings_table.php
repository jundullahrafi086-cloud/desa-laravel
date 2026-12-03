<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('surat_settings')) {
            Schema::create('surat_settings', function (Blueprint $table) {
                $table->id();
                $table->string('logo_kop')->nullable();
                $table->string('pemerintah_kabupaten')->default('PEMERINTAH DAERAH KABUPATEN TASIKMALAYA');
                $table->string('kecamatan')->default('KECAMATAN CIAWI');
                $table->string('nama_desa')->default('DESA KERTAMUKTI');
                $table->text('alamat_kop')->nullable();
                $table->text('paragraf_pembuka')->nullable();
                $table->text('paragraf_penutup')->nullable();
                $table->string('tempat_surat')->default('Kertamukti');
                $table->string('jabatan_penandatangan')->default('Kepala Desa Kertamukti');
                $table->string('nama_penandatangan')->default('SUGANDA');
                $table->string('ttd_stempel')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_settings');
    }
};
