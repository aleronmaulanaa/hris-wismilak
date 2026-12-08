<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_jawaban_pegawai', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('jawabanpegawaiid');
            $table->integer('questionid');
            $table->string('answer', 100);

            $table->foreign('jawabanpegawaiid')->references('id')->on('jawaban_pegawai');
            $table->foreign('questionid')->references('id')->on('question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_jawaban_pegawai');
    }
};
