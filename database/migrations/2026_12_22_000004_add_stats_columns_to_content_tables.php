<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('posts') && !Schema::hasColumn('posts', 'views')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->unsignedBigInteger('views')->default(0)->after('read_time');
            });
        }

        if (Schema::hasTable('travel_packages')) {
            Schema::table('travel_packages', function (Blueprint $table) {
                if (!Schema::hasColumn('travel_packages', 'views')) {
                    $table->unsignedBigInteger('views')->default(0)->after('is_pinned');
                }
                if (!Schema::hasColumn('travel_packages', 'booking_clicks')) {
                    $table->unsignedBigInteger('booking_clicks')->default(0)->after('views');
                }
            });
        }

        if (Schema::hasTable('popular_destinations') && !Schema::hasColumn('popular_destinations', 'views')) {
            Schema::table('popular_destinations', function (Blueprint $table) {
                $table->unsignedBigInteger('views')->default(0)->after('is_active');
            });
        }

        if (Schema::hasTable('galleries') && !Schema::hasColumn('galleries', 'views')) {
            Schema::table('galleries', function (Blueprint $table) {
                $table->unsignedBigInteger('views')->default(0)->after('is_active');
            });
        }

        if (Schema::hasTable('recommendations')) {
            Schema::table('recommendations', function (Blueprint $table) {
                if (!Schema::hasColumn('recommendations', 'views')) {
                    $table->unsignedBigInteger('views')->default(0)->after('is_active');
                }
                if (!Schema::hasColumn('recommendations', 'booking_clicks')) {
                    $table->unsignedBigInteger('booking_clicks')->default(0)->after('views');
                }
            });
        }

        if (Schema::hasTable('fleets') && !Schema::hasColumn('fleets', 'booking_clicks')) {
            Schema::table('fleets', function (Blueprint $table) {
                $table->unsignedBigInteger('booking_clicks')->default(0)->after('is_active');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('posts', 'views')) {
            Schema::table('posts', fn (Blueprint $t) => $t->dropColumn('views'));
        }
        if (Schema::hasColumn('travel_packages', 'views')) {
            Schema::table('travel_packages', fn (Blueprint $t) => $t->dropColumn(['views', 'booking_clicks']));
        }
        if (Schema::hasColumn('popular_destinations', 'views')) {
            Schema::table('popular_destinations', fn (Blueprint $t) => $t->dropColumn('views'));
        }
        if (Schema::hasColumn('galleries', 'views')) {
            Schema::table('galleries', fn (Blueprint $t) => $t->dropColumn('views'));
        }
        if (Schema::hasColumn('recommendations', 'views')) {
            Schema::table('recommendations', fn (Blueprint $t) => $t->dropColumn(['views', 'booking_clicks']));
        }
        if (Schema::hasColumn('fleets', 'booking_clicks')) {
            Schema::table('fleets', fn (Blueprint $t) => $t->dropColumn('booking_clicks'));
        }
    }
};
