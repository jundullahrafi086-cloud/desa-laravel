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
        if (Schema::hasTable('permohonan_surats')) {
            Schema::table('permohonan_surats', function (Blueprint $table) {
                if (!Schema::hasColumn('permohonan_surats', 'data_tambahan')) {
                    $table->json('data_tambahan')->nullable()->after('keperluan');
                }
            });
        }

        if (Schema::hasTable('surat_settings')) {
            Schema::table('surat_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_settings', 'kontak_kop')) {
                    $table->string('kontak_kop')->nullable()->after('alamat_kop');
                }
                if (!Schema::hasColumn('surat_settings', 'nipd_penandatangan')) {
                    $table->string('nipd_penandatangan', 100)->nullable()->after('nama_penandatangan');
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'tempat_lahir')) {
                    $table->string('tempat_lahir', 100)->nullable()->after('no_hp');
                }
                if (!Schema::hasColumn('users', 'tanggal_lahir')) {
                    $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
                }
                if (!Schema::hasColumn('users', 'jenis_kelamin')) {
                    $table->string('jenis_kelamin', 30)->nullable()->after('tanggal_lahir');
                }
                if (!Schema::hasColumn('users', 'agama')) {
                    $table->string('agama', 40)->nullable()->after('jenis_kelamin');
                }
                if (!Schema::hasColumn('users', 'status_perkawinan')) {
                    $table->string('status_perkawinan', 40)->nullable()->after('agama');
                }
                if (!Schema::hasColumn('users', 'pekerjaan')) {
                    $table->string('pekerjaan', 100)->nullable()->after('status_perkawinan');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('permohonan_surats') && Schema::hasColumn('permohonan_surats', 'data_tambahan')) {
            Schema::table('permohonan_surats', function (Blueprint $table) {
                $table->dropColumn('data_tambahan');
            });
        }

        if (Schema::hasTable('surat_settings')) {
            Schema::table('surat_settings', function (Blueprint $table) {
                foreach (['kontak_kop', 'nipd_penandatangan'] as $col) {
                    if (Schema::hasColumn('surat_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                foreach (['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'status_perkawinan', 'pekerjaan'] as $col) {
                    if (Schema::hasColumn('users', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
