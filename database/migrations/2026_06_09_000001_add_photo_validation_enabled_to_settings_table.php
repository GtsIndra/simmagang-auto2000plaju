<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'photo_validation_enabled')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->boolean('photo_validation_enabled')->default(true)->after('gps_validation_enabled');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('settings', 'photo_validation_enabled')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('photo_validation_enabled');
            });
        }
    }
};
