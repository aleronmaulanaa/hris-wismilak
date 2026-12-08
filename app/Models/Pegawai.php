<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pegawai extends Model
{
    public const STATUS_ACTIVE = 1;

    // Soft delete versi soal: pegawai tidak dihapus, hanya active = 0.
    public const STATUS_INACTIVE = 0;

    public const GENDER_PRIA = 'P';

    public const GENDER_WANITA = 'W';

    protected $table = 'pegawai';

    public $timestamps = false;

    protected $fillable = ['name', 'gender', 'jabatanid', 'address', 'keahlian', 'active'];

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatanid');
    }

    public function authAccount(): HasOne
    {
        return $this->hasOne(AuthAccount::class, 'pegawaiid');
    }

    public function jawabanPegawai(): HasMany
    {
        return $this->hasMany(JawabanPegawai::class, 'pegawaiid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }
}
