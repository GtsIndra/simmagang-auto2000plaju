<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('gps_validation_enabled')->default(false)->after('announcement');
            $table->decimal('office_latitude', 10, 6)->nullable()->after('gps_validation_enabled');
            $table->decimal('office_longitude', 10, 6)->nullable()->after('office_latitude');
            $table->unsignedInteger('attendance_radius')->nullable()->after('office_longitude');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->decimal('latitude', 10, 6)->nullable()->after('status');
            $table->decimal('longitude', 10, 6)->nullable()->after('latitude');
            $table->unsignedInteger('distance')->nullable()->after('longitude');
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'distance']);
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['gps_validation_enabled', 'office_latitude', 'office_longitude', 'attendance_radius']);
        });
    }
};
