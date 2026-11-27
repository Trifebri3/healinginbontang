<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('popular_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Destinasi
            $table->string('slug')->unique(); // Untuk URL detail (misal: pulau-segajah)
            $table->string('image'); // Path/URL Gambar
            $table->text('description'); // Deskripsi singkat
            $table->integer('order')->default(0); // Mengatur urutan tampilan
            $table->boolean('is_active')->default(true); // Status tampil/tidak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('popular_destinations');
    }
};
