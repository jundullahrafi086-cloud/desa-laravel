<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PermohonanSurat extends Model
{
    use HasFactory;

    protected $table = 'permohonan_surats';
    protected $guarded = ['id'];
    protected static bool $tableVerified = false;

    protected $casts = [
        'notif_read'    => 'boolean',
        'data_tambahan' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    /**
     * Pastikan tabel permohonan_surats beserta kolom data_tambahan tersedia di database.
     */
    public static function ensureTableExists(): void
    {
        if (self::$tableVerified) {
            return;
        }
        self::$tableVerified = true;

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
                $table->json('data_tambahan')->nullable();
                $table->string('lampiran')->nullable();
                $table->string('nomor_surat')->nullable();
                $table->string('status', 30)->default('menunggu');
                $table->text('catatan_admin')->nullable();
                $table->boolean('notif_read')->default(true);
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('permohonan_surats', 'data_tambahan')) {
            Schema::table('permohonan_surats', function (Blueprint $table) {
                $table->json('data_tambahan')->nullable()->after('keperluan');
            });
        }
    }
}
