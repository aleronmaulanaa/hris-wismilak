<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departemen extends Model
{
    public const STATUS_ACTIVE = 1;

    public const STATUS_INACTIVE = 0;

    protected $table = 'departemen';

    public $timestamps = false;

    protected $fillable = ['name', 'active'];

    public function jabatan(): HasMany
    {
        return $this->hasMany(Jabatan::class, 'departemenid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }

    /**
     * Memuat hanya jabatan aktif, untuk dropdown jabatan yang dikelompokkan per departemen.
     */
    public function scopeWithActiveJabatan(Builder $query): Builder
    {
        return $query->with(['jabatan' => fn (HasMany $jabatan) => $jabatan->active()->orderBy('name')]);
    }
}
