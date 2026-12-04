<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jadwal_pekerjaans', function (Blueprint $table) {
            $table->time('waktu_mulai')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('jadwal_pekerjaans')->whereNull('waktu_mulai')->exists()) {
            throw new RuntimeException('Cannot require a start time while schedule records have no start time.');
        }

        Schema::table('jadwal_pekerjaans', function (Blueprint $table) {
            $table->time('waktu_mulai')->nullable(false)->change();
        });
    }
};
