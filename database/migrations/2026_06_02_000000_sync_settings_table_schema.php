<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('settings')) {
            if (! Schema::hasColumn('settings', 'late_limit')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->time('late_limit')->default('08:05:00');
                });
            }

            if (! Schema::hasColumn('settings', 'max_check_in')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->time('max_check_in')->nullable()->default(null);
                });
            }

            if (! Schema::hasColumn('settings', 'max_check_out')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->time('max_check_out')->nullable()->default(null);
                });
            }

            if (! Schema::hasColumn('settings', 'work_days')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->string('work_days')->default('Senin-Sabtu');
                });
            }

            if (! Schema::hasColumn('settings', 'attendance_status')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->string('attendance_status')->default('Aktif');
                });
            }

            if (! Schema::hasColumn('settings', 'announcement')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->text('announcement')->nullable();
                });
            }

            if (! Schema::hasColumn('settings', 'system_name')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->string('system_name')->default('Sistem Absensi');
                });
            }

            if (! Schema::hasColumn('settings', 'institution_name')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->string('institution_name')->nullable();
                });
            }

            if (! Schema::hasColumn('settings', 'active_year')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->integer('active_year')->nullable();
                });
            }

            if (! Schema::hasColumn('settings', 'logo')) {
                Schema::table('settings', function (Blueprint $table) {
                    $table->string('logo')->nullable();
                });
            }
        }

        if (Schema::hasTable('settings') && DB::table('settings')->count() === 0) {
            DB::table('settings')->insert([
                'system_name' => 'Sistem Absensi',
                'institution_name' => 'Auto2000 Plaju',
                'check_in_time' => '08:00:00',
                'check_out_time' => '17:00:00',
                'late_limit' => '08:05:00',
                'max_check_in' => null,
                'max_check_out' => null,
                'work_days' => 'Senin-Sabtu',
                'attendance_status' => 'Aktif',
                'announcement' => null,
                'active_year' => date('Y'),
                'logo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            if (Schema::hasColumn('settings', 'late_limit')) {
                $table->dropColumn('late_limit');
            }
            if (Schema::hasColumn('settings', 'max_check_in')) {
                $table->dropColumn('max_check_in');
            }
            if (Schema::hasColumn('settings', 'max_check_out')) {
                $table->dropColumn('max_check_out');
            }
            if (Schema::hasColumn('settings', 'work_days')) {
                $table->dropColumn('work_days');
            }
            if (Schema::hasColumn('settings', 'attendance_status')) {
                $table->dropColumn('attendance_status');
            }
            if (Schema::hasColumn('settings', 'announcement')) {
                $table->dropColumn('announcement');
            }
        });
    }
};
