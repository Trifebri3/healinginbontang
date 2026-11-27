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
        // 1. hero_settings
        if (Schema::hasTable('hero_settings')) {
            Schema::table('hero_settings', function (Blueprint $table) {
                $table->string('title_en')->nullable()->after('title');
                $table->string('subtitle_en')->nullable()->after('subtitle');
            });
        }

        // 2. about_settings
        if (Schema::hasTable('about_settings')) {
            Schema::table('about_settings', function (Blueprint $table) {
                $table->string('heading_en')->nullable()->after('heading');
                $table->text('opening_story_en')->nullable()->after('opening_story');
                $table->string('quote_en')->nullable()->after('quote');
                $table->text('mission_text_en')->nullable()->after('mission_text');
            });
        }

        // 3. travel_packages
        if (Schema::hasTable('travel_packages')) {
            Schema::table('travel_packages', function (Blueprint $table) {
                $table->string('name_en')->nullable()->after('name');
                $table->string('duration_en')->nullable()->after('duration');
            });
        }

        // 4. features
        if (Schema::hasTable('features')) {
            Schema::table('features', function (Blueprint $table) {
                $table->string('title_en')->nullable()->after('title');
                $table->text('description_en')->nullable()->after('description');
            });
        }

        // 5. popular_destinations
        if (Schema::hasTable('popular_destinations')) {
            Schema::table('popular_destinations', function (Blueprint $table) {
                $table->string('name_en')->nullable()->after('name');
                $table->text('description_en')->nullable()->after('description');
            });
        }

        // 6. promos
        if (Schema::hasTable('promos')) {
            Schema::table('promos', function (Blueprint $table) {
                $table->string('label_en')->nullable()->after('label');
                $table->string('title_en')->nullable()->after('title');
                $table->text('description_en')->nullable()->after('description');
            });
        }

        // 7. promo_items
        if (Schema::hasTable('promo_items')) {
            Schema::table('promo_items', function (Blueprint $table) {
                $table->string('category_en')->nullable()->after('category');
                $table->string('badge_text_en')->nullable()->after('badge_text');
                $table->string('discount_label_en')->nullable()->after('discount_label');
                $table->text('short_desc_en')->nullable()->after('short_desc');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop translations
        if (Schema::hasTable('hero_settings')) {
            Schema::table('hero_settings', function (Blueprint $table) {
                $table->dropColumn(['title_en', 'subtitle_en']);
            });
        }
        if (Schema::hasTable('about_settings')) {
            Schema::table('about_settings', function (Blueprint $table) {
                $table->dropColumn(['heading_en', 'opening_story_en', 'quote_en', 'mission_text_en']);
            });
        }
        if (Schema::hasTable('travel_packages')) {
            Schema::table('travel_packages', function (Blueprint $table) {
                $table->dropColumn(['name_en', 'duration_en']);
            });
        }
        if (Schema::hasTable('features')) {
            Schema::table('features', function (Blueprint $table) {
                $table->dropColumn(['title_en', 'description_en']);
            });
        }
        if (Schema::hasTable('popular_destinations')) {
            Schema::table('popular_destinations', function (Blueprint $table) {
                $table->dropColumn(['name_en', 'description_en']);
            });
        }
        if (Schema::hasTable('promos')) {
            Schema::table('promos', function (Blueprint $table) {
                $table->dropColumn(['label_en', 'title_en', 'description_en']);
            });
        }
        if (Schema::hasTable('promo_items')) {
            Schema::table('promo_items', function (Blueprint $table) {
                $table->dropColumn(['category_en', 'badge_text_en', 'discount_label_en', 'short_desc_en']);
            });
        }
    }
};
