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
        Schema::table('pertanians', function (Blueprint $table) {
            $table->boolean('menerima_pekerja')->default(false);
            $table->unsignedInteger('kuota_pekerja')->nullable();
            $table->unsignedTinyInteger('usia_pekerja_min')->default(18);
            $table->unsignedTinyInteger('usia_pekerja_max')->default(100);
        });

        DB::table('pertanians')->update(['menerima_pekerja' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pertanians', function (Blueprint $table) {
            $table->dropColumn([
                'menerima_pekerja',
                'kuota_pekerja',
                'usia_pekerja_min',
                'usia_pekerja_max',
            ]);
        });
    }
};
