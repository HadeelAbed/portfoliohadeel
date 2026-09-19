<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('date_ar');
            $table->string('date_en');
            $table->string('role_ar');
            $table->string('role_en');
            $table->string('company_ar');
            $table->string('company_en');
            $table->text('description_ar');
            $table->text('description_en');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};
