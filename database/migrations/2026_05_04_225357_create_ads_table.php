<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul Iklan
            $table->string('image'); // Path/Nama File Gambar
            $table->string('link')->nullable(); // Link tujuan saat diklik (URL)
            $table->enum('position', ['home_top', 'sidebar', 'footer'])->default('home_top'); // Letak Iklan
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
