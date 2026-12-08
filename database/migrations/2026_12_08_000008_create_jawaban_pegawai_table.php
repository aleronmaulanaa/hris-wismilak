<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_pegawai', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('pegawaiid');
            $table->integer('active');

            $table->foreign('pegawaiid')->references('id')->on('pegawai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_pegawai');
    }
};
