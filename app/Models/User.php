<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected static bool $schemaChecked = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'foto',
        'role',
        'nik',
        'rt',
        'rw',
        'kepunduhan',
        'desa',
        'no_hp',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'status_perkawinan',
        'pekerjaan',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Cek apakah user adalah Admin Desa.
     */
    public function isAdmin(): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        // Fallback untuk akun admin pertama jika kolom role belum terupdate
        if ($this->id === 1 && $this->role !== 'warga') {
            return true;
        }

        return false;
    }

    /**
     * Cek apakah user adalah Warga.
     */
    public function isWarga(): bool
    {
        return !$this->isAdmin();
    }

    /**
     * Pastikan kolom role & identitas warga sudah tersedia di tabel users, serta akun admin utama tersedia.
     */
    public static function ensureWargaColumns(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        if (!Schema::hasTable('users')) {
            return;
        }

        if (!Schema::hasColumn('users', 'role')) {
            try {
                DB::statement("ALTER TABLE `users` MODIFY COLUMN `foto` VARCHAR(255) NULL");
            } catch (\Throwable $e) {
                // Abaikan jika sudah nullable
            }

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

            DB::table('users')
                ->where('id', 1)
                ->orWhere('email', 'admin@kertamuktidesa.id')
                ->update(['role' => 'admin']);
        }

        if (!Schema::hasColumn('users', 'tempat_lahir')) {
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

        // Hanya buat akun admin bawaan jika belum ada satu pun akun admin di database
        if (self::where('role', 'admin')->count() === 0) {
            $firstUser = self::where('email', 'admin@kertamuktidesa.id')->first() ?? self::find(1);
            if ($firstUser) {
                $firstUser->update(['role' => 'admin']);
            } else {
                self::create([
                    'name'     => 'Admin Desa Kertamukti',
                    'email'    => 'admin@kertamuktidesa.id',
                    'password' => 'kertamukti123',
                    'role'     => 'admin',
                    'foto'     => null,
                ]);
            }
        }
    }
}
