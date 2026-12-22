<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->text('tagline')->nullable();
            $table->string('address')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_display')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('facebook_url')->nullable();

            // Hero extra texts
            $table->string('hero_no_min_label')->nullable();
            $table->text('hero_trust_pills')->nullable();

            // Section Paket Wisata
            $table->string('pkg_eyebrow')->nullable();
            $table->string('pkg_title')->nullable();
            $table->text('pkg_subtitle')->nullable();
            $table->string('pkg_banner_text')->nullable();

            // Section Destinasi
            $table->string('desti_eyebrow')->nullable();
            $table->string('desti_title')->nullable();
            $table->text('desti_subtitle')->nullable();

            // Section Armada
            $table->string('armada_eyebrow')->nullable();
            $table->string('armada_title')->nullable();
            $table->text('armada_subtitle')->nullable();

            // Section Keunggulan (Why Us)
            $table->string('why_badge')->nullable();
            $table->string('why_title')->nullable();
            $table->text('why_subtitle')->nullable();
            $table->string('why_image')->nullable();

            // Section Galeri
            $table->string('galeri_eyebrow')->nullable();
            $table->string('galeri_title')->nullable();
            $table->text('galeri_subtitle')->nullable();

            // Section Testimoni
            $table->string('testi_eyebrow')->nullable();
            $table->string('testi_title')->nullable();
            $table->text('testi_subtitle')->nullable();

            // Section Artikel
            $table->string('artikel_eyebrow')->nullable();
            $table->string('artikel_title')->nullable();
            $table->text('artikel_subtitle')->nullable();

            // Section CTA Closing / Kontak
            $table->string('cta_title')->nullable();
            $table->text('cta_subtitle')->nullable();
            $table->string('cta_button_text')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
