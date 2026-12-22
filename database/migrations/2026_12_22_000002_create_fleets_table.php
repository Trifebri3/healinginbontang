<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fleets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge')->nullable();
            $table->string('image')->nullable();
            $table->string('capacity')->nullable();
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->string('charter_price_text')->nullable();
            $table->string('charter_note')->nullable();
            $table->text('specs')->nullable();
            $table->text('facilities')->nullable();
            $table->text('safety')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fleets');
    }
};
