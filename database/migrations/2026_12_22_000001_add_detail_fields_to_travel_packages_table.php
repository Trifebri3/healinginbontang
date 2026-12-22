<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('travel_packages', function (Blueprint $table) {
            $table->text('description')->nullable()->after('promo_badge');
            $table->string('meeting_point')->nullable()->after('description');
            $table->string('participant_note')->nullable()->after('meeting_point');
            $table->string('price_note')->nullable()->after('participant_note');
            $table->text('includes')->nullable()->after('price_note');
            $table->text('excludes')->nullable()->after('includes');
            $table->text('itinerary')->nullable()->after('excludes');
            $table->text('terms')->nullable()->after('itinerary');
        });
    }

    public function down(): void
    {
        Schema::table('travel_packages', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'meeting_point',
                'participant_note',
                'price_note',
                'includes',
                'excludes',
                'itinerary',
                'terms',
            ]);
        });
    }
};
