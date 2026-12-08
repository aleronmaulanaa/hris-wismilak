<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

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

    /**
     * Manager = pegawai yang jabatannya kepala departemen (iskepaladepartement = 1).
     * loadMissing() memuat relasi sekali saja, jadi aman dipanggil berulang dari view.
     */
    public function isManager(): bool
    {
        $this->loadMissing('pegawai.jabatan');

        return $this->pegawai?->jabatan?->isKepalaDepartemen() ?? false;
    }
}
