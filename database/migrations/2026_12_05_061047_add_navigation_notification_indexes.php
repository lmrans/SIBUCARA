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
        Schema::table('memberships', function (Blueprint $table) {
            $table->index(['status', 'dilihat_pemilik_pada', 'pertanian_id'], 'memberships_pengajuan_belum_dilihat_index');
        });

        Schema::table('notifikasis', function (Blueprint $table) {
            $table->index(['status_baca', 'user_id', 'id'], 'notifikasis_belum_dibaca_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropIndex('memberships_pengajuan_belum_dilihat_index');
        });

        Schema::table('notifikasis', function (Blueprint $table) {
            $table->dropIndex('notifikasis_belum_dibaca_index');
        });
    }
};
