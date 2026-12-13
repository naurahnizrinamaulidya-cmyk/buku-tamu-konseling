<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique();   // NIS (siswa) atau NIP (admin)
            $table->string('role', 10)->default('siswa');
            $table->string('kelas', 20)->nullable();
            $table->string('jurusan', 10)->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('jabatan')->nullable();
            $table->string('bidang')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropSoftDeletes();
            $table->dropColumn(['username', 'role', 'kelas', 'jurusan', 'no_telepon', 'jabatan', 'bidang']);
        });
    }
};
