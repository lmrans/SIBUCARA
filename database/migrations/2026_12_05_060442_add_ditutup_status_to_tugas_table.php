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
        Schema::table('tugas', function (Blueprint $table) {
            $table->enum('status', ['terjadwal', 'berlangsung', 'selesai', 'ditutup'])
                ->default('terjadwal')
                ->change();
        });

        DB::table('tugas')
            ->whereIn('id', DB::table('laporan_pekerjaans')->select('tugas_id')->where('status_validasi', 'ditolak'))
            ->whereNotIn('id', DB::table('laporan_pekerjaans')->select('tugas_id')->where('status_validasi', 'disetujui'))
            ->update(['status' => 'ditutup', 'selesai_pada' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('tugas')->where('status', 'ditutup')->update(['status' => 'berlangsung']);

        Schema::table('tugas', function (Blueprint $table) {
            $table->enum('status', ['terjadwal', 'berlangsung', 'selesai'])
                ->default('terjadwal')
                ->change();
        });
    }
};
