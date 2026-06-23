<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Use raw SQL to avoid requiring doctrine/dbal for column changes
        try {
            DB::statement("ALTER TABLE `settings` MODIFY `max_check_in` TIME NULL;");
        } catch (\Throwable $e) {
            // ignore if fails
        }

        try {
            DB::statement("ALTER TABLE `settings` MODIFY `max_check_out` TIME NULL;");
        } catch (\Throwable $e) {
            // ignore if fails
        }
    }

    public function down()
    {
        try {
            DB::statement("ALTER TABLE `settings` MODIFY `max_check_in` TIME NOT NULL DEFAULT '10:00:00';");
        } catch (\Throwable $e) {
        }

        try {
            DB::statement("ALTER TABLE `settings` MODIFY `max_check_out` TIME NOT NULL DEFAULT '20:00:00';");
        } catch (\Throwable $e) {
        }
    }
};
