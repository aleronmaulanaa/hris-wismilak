<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

/**
 * Akun login dari tabel `auth`. Nama kelas bukan "Auth" agar tidak bentrok dengan facade Auth.
 */
class AuthAccount extends Authenticatable
{
    public const STATUS_ACTIVE = 1;

    public const STATUS_INACTIVE = 0;

    protected $table = 'auth';

    public $timestamps = false;

    protected $fillable = ['pegawaiid', 'password', 'username', 'active'];

    protected $hidden = ['password'];

    // Tabel auth dari soal tidak punya kolom remember_token, jadi fitur "remember me" dimatikan.
    protected $rememberTokenName = '';

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawaiid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }

    public static function findActiveByUsername(string $username): ?self
    {
        return self::active()->where('username', $username)->with('pegawai')->first();
    }

    /**
     * Syarat login (asumsi A7): password cocok dengan hash bcrypt dan pegawainya masih aktif,
     * sehingga pegawai yang sudah di-soft delete (BR-02) tidak bisa masuk lagi.
     * Status aktif akun sendiri sudah dicek di findActiveByUsername().
     */
    public function canLogin(string $plainPassword): bool
    {
        return Hash::check($plainPassword, $this->password) && ($this->pegawai?->isActive() ?? false);
    }

    /**
     * Manager = pegawai yang jabatannya kepala departemen (iskepaladepartement = 1).
     * Dipanggil dari NavigationComposer, middleware EnsureManager, dan QuizAnalyticsService;
     * loadMissing() memuat relasi sekali saja, jadi pemanggilan berulang tidak menambah query.
     */
    public function isManager(): bool
    {
        $this->loadMissing('pegawai.jabatan');

        return $this->pegawai?->jabatan?->isKepalaDepartemen() ?? false;
    }
}
