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
        Schema::table('bukti_pekerjaans', function (Blueprint $table) {
            $table->boolean('ditambahkan_saat_revisi')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukti_pekerjaans', function (Blueprint $table) {
            $table->dropColumn('ditambahkan_saat_revisi');
        });
    }
};
