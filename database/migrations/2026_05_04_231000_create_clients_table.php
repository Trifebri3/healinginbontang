<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');         // Nama Brand/Perusahaan
            $table->string('logo');         // Path gambar logo
            $table->string('website_link')->nullable(); // Link ke website client (opsional)
            $table->integer('sort_order')->default(0);  // Untuk mengatur urutan tampilan
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
