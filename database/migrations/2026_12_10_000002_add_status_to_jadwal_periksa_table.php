<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('jadwal_periksa', 'status')) {
            Schema::table('jadwal_periksa', function (Blueprint $table) {
                $table->enum('status', ['aktif', 'tidak aktif'])->default('aktif')->after('jam_selesai');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('jadwal_periksa', 'status')) {
            Schema::table('jadwal_periksa', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
