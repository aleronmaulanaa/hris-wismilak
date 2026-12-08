<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departemen', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 100);
            $table->integer('active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departemen');
    }
};
