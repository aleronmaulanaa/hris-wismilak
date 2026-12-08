<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Keahlian extends Model
{
    public const STATUS_ACTIVE = 1;

    public const STATUS_INACTIVE = 0;

    protected $table = 'keahlian';

    public $timestamps = false;

    protected $fillable = ['name', 'active'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }

    /**
     * Peta id => nama keahlian aktif, dipakai untuk menerjemahkan kolom pegawai.keahlian ("1,3,5").
     *
     * @return array<int, string>
     */
    public static function activeNamesById(): array
    {
        return self::active()->orderBy('id')->pluck('name', 'id')->all();
    }
}
