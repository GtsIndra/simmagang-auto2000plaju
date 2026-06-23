<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Try using the fluent ->change() (requires doctrine/dbal).
        try {
            Schema::table('settings', function (Blueprint $table) {
                $table->time('max_check_in')->nullable()->change();
                $table->time('max_check_out')->nullable()->change();
            });
        } catch (\Throwable $e) {
            // Fallback to raw SQL if change() is not available.
            try {
                DB::statement("ALTER TABLE `settings` MODIFY `max_check_in` TIME NULL;");
                DB::statement("ALTER TABLE `settings` MODIFY `max_check_out` TIME NULL;");
            } catch (\Throwable $ex) {
                // If both approaches fail, rethrow to make migration visible to developer.
                throw $ex;
            }
        }
    }

    public function down()
    {
        try {
            Schema::table('settings', function (Blueprint $table) {
                $table->time('max_check_in')->nullable(false)->default('10:00:00')->change();
                $table->time('max_check_out')->nullable(false)->default('20:00:00')->change();
            });
        } catch (\Throwable $e) {
            try {
                DB::statement("ALTER TABLE `settings` MODIFY `max_check_in` TIME NOT NULL DEFAULT '10:00:00';");
                DB::statement("ALTER TABLE `settings` MODIFY `max_check_out` TIME NOT NULL DEFAULT '20:00:00';");
            } catch (\Throwable $ex) {
                throw $ex;
            }
        }
    }
};
