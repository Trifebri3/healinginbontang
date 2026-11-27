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
    Schema::create('travel_packages', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug'); // Untuk link detail
        $table->string('image')->nullable();
        $table->string('duration'); // Contoh: "1 hari" atau "2 jam"
        $table->integer('rating')->default(5);
        $table->decimal('old_price', 12, 2)->nullable();
        $table->decimal('current_price', 12, 2);
        $table->string('promo_badge')->nullable(); // Contoh: "Hemat 15%"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_packages');
    }
};
