<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auth', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('pegawaiid');
            $table->string('password', 255);
            $table->string('username', 100)->unique();
            $table->integer('active');

            $table->foreign('pegawaiid')->references('id')->on('pegawai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth');
    }
};
