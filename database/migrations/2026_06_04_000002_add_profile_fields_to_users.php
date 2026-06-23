<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'profile_photo_path')) {
                $table->string('profile_photo_path')->nullable()->after('remember_token');
            }
            $table->string('nim')->nullable()->after('profile_photo_path');
            $table->string('jurusan')->nullable()->after('nim');
            $table->unsignedSmallInteger('semester')->nullable()->after('jurusan');
            $table->string('asal_kampus')->nullable()->after('semester');
            $table->string('phone')->nullable()->after('asal_kampus');
            $table->string('divisi_magang')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim', 'jurusan', 'semester', 'asal_kampus', 'phone', 'divisi_magang']);
        });
    }
};
