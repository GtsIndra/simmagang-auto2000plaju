<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('checkin_photo')->nullable()->after('distance');
            $table->string('checkout_photo')->nullable()->after('checkin_photo');
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['checkin_photo', 'checkout_photo']);
        });
    }
};
