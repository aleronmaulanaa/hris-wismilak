<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('iskepaladepartement');
            $table->integer('departemenid');
            $table->string('name', 100);
            $table->integer('active');

            $table->foreign('departemenid')->references('id')->on('departemen');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan');
    }
};
