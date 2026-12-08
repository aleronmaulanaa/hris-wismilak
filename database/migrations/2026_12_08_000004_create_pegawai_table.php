<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 150);
            $table->string('gender', 1);
            $table->integer('jabatanid');
            $table->string('address', 200);
            $table->string('keahlian', 100);
            $table->integer('active');

            $table->foreign('jabatanid')->references('id')->on('jabatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
