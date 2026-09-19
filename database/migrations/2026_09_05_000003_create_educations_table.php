<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('school_ar');
            $table->string('school_en');
            $table->string('year_ar');
            $table->string('year_en');
            $table->string('badge_ar')->nullable();
            $table->string('badge_en')->nullable();
            $table->string('badge_color')->default('green');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
