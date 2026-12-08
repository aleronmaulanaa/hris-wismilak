<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    public const STATUS_ACTIVE = 1;

    // Berbeda dari tabel lain: soal memakai 2 (bukan 0) untuk nonaktif.
    public const STATUS_INACTIVE = 2;

    protected $table = 'question';

    public $timestamps = false;

    protected $fillable = ['question', 'active'];

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'questionid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }
}
