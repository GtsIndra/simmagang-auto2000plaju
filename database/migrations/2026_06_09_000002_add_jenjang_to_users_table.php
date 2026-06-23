<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'jenjang')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('jenjang')->nullable()->after('jurusan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'jenjang')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('jenjang');
            });
        }
    }
};
