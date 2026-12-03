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
        if (!Schema::hasTable('permohonan_surats')) {
            Schema::create('permohonan_surats', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('layanan_id')->nullable();
                $table->string('jenis_surat');
                $table->string('nama');
                $table->string('nik', 20);
                $table->string('rt', 10);
                $table->string('rw', 10);
                $table->string('kepunduhan', 100);
                $table->string('desa', 100)->default('Desa Kertamukti');
                $table->text('keperluan');
                $table->string('lampiran')->nullable();
                $table->string('nomor_surat')->nullable();
                $table->string('status', 30)->default('menunggu'); // menunggu, diterima, ditolak
                $table->text('catatan_admin')->nullable();
                $table->boolean('notif_read')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_surats');
    }
};
