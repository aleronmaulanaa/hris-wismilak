<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailJawabanPegawai extends Model
{
    protected $table = 'detail_jawaban_pegawai';

    public $timestamps = false;

    protected $fillable = ['jawabanpegawaiid', 'questionid', 'answer'];

    public function jawabanPegawai(): BelongsTo
    {
        return $this->belongsTo(JawabanPegawai::class, 'jawabanpegawaiid');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'questionid');
    }
}
