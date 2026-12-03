<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role', 20)->default('warga')->after('email');
                }
                if (!Schema::hasColumn('users', 'nik')) {
                    $table->string('nik', 20)->nullable()->after('role');
                }
                if (!Schema::hasColumn('users', 'rt')) {
                    $table->string('rt', 10)->nullable()->after('nik');
                }
                if (!Schema::hasColumn('users', 'rw')) {
                    $table->string('rw', 10)->nullable()->after('rt');
                }
                if (!Schema::hasColumn('users', 'kepunduhan')) {
                    $table->string('kepunduhan', 100)->nullable()->after('rw');
                }
                if (!Schema::hasColumn('users', 'desa')) {
                    $table->string('desa', 100)->nullable()->default('Desa Kertamukti')->after('kepunduhan');
                }
                if (!Schema::hasColumn('users', 'no_hp')) {
                    $table->string('no_hp', 30)->nullable()->after('desa');
                }
            });

            // Pastikan akun admin utama yang sudah ada berstatus role = 'admin'
            DB::table('users')
                ->where('id', 1)
                ->orWhere('email', 'admin@kertamuktidesa.id')
                ->update(['role' => 'admin']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $cols = ['role', 'nik', 'rt', 'rw', 'kepunduhan', 'desa', 'no_hp'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('users', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
