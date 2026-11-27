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
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50)->default('penginapan'); // penginapan, kuliner, oleh-oleh
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('badge')->nullable(); // contoh: Hotel Berbintang, Kuliner Legendaris
            $table->string('badge_en')->nullable();
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->string('location')->nullable(); // contoh: Jl. Pupuk Raya, Bontang
            $table->string('location_en')->nullable();
            $table->text('short_description');
            $table->text('short_description_en')->nullable();
            $table->longText('content')->nullable();
            $table->longText('content_en')->nullable();
            $table->string('price_range')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
