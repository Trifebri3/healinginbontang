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
        Schema::create('recommendation_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true); // Toggle section & menu on/off
            $table->string('badge')->default('Pusat Informasi Bontang');
            $table->string('badge_en')->default('Bontang Information Center');
            $table->string('title')->default('Rekomendasi Terbaik di Kota Bontang');
            $table->string('title_en')->default('Best Recommendations in Bontang City');
            $table->text('subtitle')->nullable();
            $table->text('subtitle_en')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendation_settings');
    }
};
