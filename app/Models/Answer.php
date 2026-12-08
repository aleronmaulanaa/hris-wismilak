<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    public const STATUS_ACTIVE = 1;

    // Berbeda dari tabel lain: soal memakai 2 (bukan 0) untuk nonaktif.
    public const STATUS_INACTIVE = 2;

    public const IS_ANSWER_YES = 1;

    public const IS_ANSWER_NO = 0;

    protected $table = 'answer';

    public $timestamps = false;

    protected $fillable = ['questionid', 'text', 'isanswer', 'active'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'questionid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }
}
