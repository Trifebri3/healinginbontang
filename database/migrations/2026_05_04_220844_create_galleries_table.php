<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image'); // Path gambar

            /**
             * 'type' digunakan untuk menentukan ukuran Bento Grid:
             * 'large' (span 2x2), 'wide' (span 2x1), 'normal' (1x1)
             */
            $table->enum('type', ['normal', 'large', 'wide'])->default('normal');

            $table->integer('order')->default(0); // Untuk mengatur urutan tampilan
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
