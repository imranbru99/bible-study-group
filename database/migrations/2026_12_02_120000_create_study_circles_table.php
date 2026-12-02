<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_circles', function (Blueprint $table) {
            $table->id();
            $table->string('circle_name');
            $table->string('chapter_ref');
            $table->date('meets_on')->nullable();
            $table->string('host_name');
            $table->string('next_bringer');
            $table->string('level');
            $table->text('question')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_circles');
    }
};
