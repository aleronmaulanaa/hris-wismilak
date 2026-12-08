<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answer', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('questionid');
            $table->string('text', 300);
            $table->integer('isanswer');
            $table->integer('active');

            $table->foreign('questionid')->references('id')->on('question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answer');
    }
};
