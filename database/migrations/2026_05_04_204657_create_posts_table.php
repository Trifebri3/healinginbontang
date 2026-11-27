<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->string('category'); // Travel Tips, Kuliner, dll
        $table->string('image');    // URL Gambar
        $table->text('excerpt');    // Ringkasan pendek
        $table->longText('content'); // Isi lengkap
        $table->integer('read_time')->default(5);
        $table->date('published_at');
        $table->json('meta_json')->nullable(); // Untuk data tambahan (misal: tags, author, dll)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
