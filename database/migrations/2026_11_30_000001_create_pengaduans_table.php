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
        if (!Schema::hasTable('pengaduans')) {
            Schema::create('pengaduans', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('nik', 20);
                $table->string('rt', 10);
                $table->string('rw', 10);
                $table->string('kepunduhan');
                $table->string('desa')->default('Desa Kertamukti');
                $table->string('jenis_pengaduan');
                $table->string('ditujukan_ke');
                $table->text('isi_pengaduan')->nullable();
                $table->string('bukti_pengaduan')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
