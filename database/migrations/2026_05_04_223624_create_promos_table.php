<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Utama Promo (Konten Kiri & Global)
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('label')->default('Limited Offer');
            $table->string('title'); // Contoh: "Healing di Bontang"
            $table->text('description');
            $table->dateTime('end_date'); // Untuk target Countdown Timer
            $table->string('wa_link'); // Link WhatsApp
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tabel Item Tiket Promo (Konten Kanan)
        Schema::create('promo_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_id')->constrained()->onDelete('cascade');
            $table->string('category'); // Contoh: Snorkeling Island Tour
            $table->decimal('old_price', 12, 2)->nullable();
            $table->decimal('new_price', 12, 2);
            $table->string('badge_text')->nullable(); // Contoh: Spesial Anak
            $table->string('discount_label')->nullable(); // Contoh: Save 50%
            $table->text('short_desc')->nullable(); // Deskripsi kecil di bawah badge
            $table->string('type')->default('main'); // 'main' atau 'child' untuk variasi desain
            $table->json('pricing_details')->nullable(); // Untuk detail harga ganda (seperti tiket anak)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_items');
        Schema::dropIfExists('promos');
    }
};
