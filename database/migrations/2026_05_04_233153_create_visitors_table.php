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
    Schema::create('visitors', function (Blueprint $table) {
        $table->id();
        $table->string('ip_address')->nullable();
        $table->string('page_url')->nullable();
        $table->string('user_agent')->nullable(); // Informasi Browser/HP
        $table->string('device')->nullable();     // Mobile, Desktop, Tablet
        $table->string('platform')->nullable();   // Windows, Android, iOS
        $table->string('browser')->nullable();    // Chrome, Safari, etc
        $table->date('visit_date');               // Untuk filter harian
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
