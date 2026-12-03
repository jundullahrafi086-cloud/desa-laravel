<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduans';
    protected $guarded = ['id'];
    protected static bool $tableVerified = false;

    /**
     * Pastikan tabel pengaduans tersedia di database.
     */
    public static function ensureTableExists(): void
    {
        if (self::$tableVerified) {
            return;
        }
        self::$tableVerified = true;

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
}
