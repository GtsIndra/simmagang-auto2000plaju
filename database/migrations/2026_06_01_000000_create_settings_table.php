<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->time('check_in_time')->default('08:00:00');
            $table->time('check_out_time')->default('17:00:00');
            $table->time('late_limit')->default('08:05:00');
            $table->time('max_check_in')->nullable()->default(null);
            $table->time('max_check_out')->nullable()->default(null);
            $table->string('work_days')->default('Senin-Sabtu');
            $table->string('attendance_status')->default('Aktif');
            $table->text('announcement')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
