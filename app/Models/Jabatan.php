<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    public const STATUS_ACTIVE = 1;

    public const STATUS_INACTIVE = 0;

    public const KEPALA_DEPARTEMEN = 1;

    public const LEVEL_MANAGER = 1;

    public const LEVEL_SUPERVISOR = 2;

    public const LEVEL_STAFF = 3;

    // Label legenda warna node org chart.
    public const LEVEL_LABELS = [
        self::LEVEL_MANAGER => 'Manager',
        self::LEVEL_SUPERVISOR => 'Supervisor',
        self::LEVEL_STAFF => 'Staff',
    ];

    public const SUPERVISOR_PREFIX = 'Supervisor';

    protected $table = 'jabatan';

    public $timestamps = false;

    protected $fillable = ['iskepaladepartement', 'departemenid', 'name', 'active'];

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class, 'departemenid');
    }

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'jabatanid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }

    public function isKepalaDepartemen(): bool
    {
        return (int) $this->iskepaladepartement === self::KEPALA_DEPARTEMEN;
    }

    /**
     * Level jabatan untuk urutan & warna node org chart (asumsi A2), bukan garis lapor.
     */
    public function level(): int
    {
        if ($this->isKepalaDepartemen()) {
            return self::LEVEL_MANAGER;
        }

        // Soal tidak punya kolom level, jadi Supervisor dikenali dari awalan nama jabatan.
        if (str_starts_with($this->name, self::SUPERVISOR_PREFIX)) {
            return self::LEVEL_SUPERVISOR;
        }

        return self::LEVEL_STAFF;
    }
}
