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
        Schema::table('lahans', function (Blueprint $table) {
            $table->foreignId('pertanian_id')->nullable()->after('id')->constrained('pertanians')->cascadeOnDelete();
            $table->string('kode_lahan', 100)->nullable()->after('pertanian_id');
            $table->unique(['pertanian_id', 'kode_lahan'], 'lahans_pertanian_id_kode_lahan_unique');
        });

        Schema::table('tanamen', function (Blueprint $table) {
            $table->foreignId('lahan_id')->nullable()->after('pertanian_id')->constrained('lahans')->nullOnDelete();
            $table->string('foto')->nullable()->after('status');
            $table->string('tahap_pertumbuhan', 20)->nullable()->after('foto');
            $table->text('kondisi_tanaman')->nullable()->after('tahap_pertumbuhan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tanamen', function (Blueprint $table) {
            $table->dropForeign(['lahan_id']);
            $table->dropColumn(['lahan_id', 'foto', 'tahap_pertumbuhan', 'kondisi_tanaman']);
        });

        Schema::table('lahans', function (Blueprint $table) {
            $table->dropUnique('lahans_pertanian_id_kode_lahan_unique');
            $table->dropForeign(['pertanian_id']);
            $table->dropColumn(['pertanian_id', 'kode_lahan']);
        });
    }
};
