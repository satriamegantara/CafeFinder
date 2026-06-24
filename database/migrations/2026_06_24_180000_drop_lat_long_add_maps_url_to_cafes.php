<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('cafes', 'latitude') || Schema::hasColumn('cafes', 'longitude')) {
            Schema::table('cafes', function (Blueprint $table) {
                if (Schema::hasColumn('cafes', 'latitude')) {
                    $table->dropColumn('latitude');
                }
                if (Schema::hasColumn('cafes', 'longitude')) {
                    $table->dropColumn('longitude');
                }
            });
        }

        if (!Schema::hasColumn('cafes', 'maps_url')) {
            Schema::table('cafes', function (Blueprint $table) {
                $table->string('maps_url')->nullable()->after('city');
            });
        }
    }

    public function down(): void
    {
        Schema::table('cafes', function (Blueprint $table) {
            if (Schema::hasColumn('cafes', 'maps_url')) {
                $table->dropColumn('maps_url');
            }
            if (!Schema::hasColumn('cafes', 'latitude')) {
                $table->decimal('latitude', 10, 8)->nullable();
            }
            if (!Schema::hasColumn('cafes', 'longitude')) {
                $table->decimal('longitude', 11, 8)->nullable();
            }
        });
    }
};