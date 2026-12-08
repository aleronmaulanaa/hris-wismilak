<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JawabanPegawai extends Model
{
    public const STATUS_ACTIVE = 1;

    public const STATUS_INACTIVE = 0;

    protected $table = 'jawaban_pegawai';

    public $timestamps = false;

    protected $fillable = ['pegawaiid', 'active'];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawaiid');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailJawabanPegawai::class, 'jawabanpegawaiid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }
}
