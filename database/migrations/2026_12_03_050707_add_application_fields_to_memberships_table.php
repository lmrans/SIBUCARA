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
            $table->string('no_hp', 20)->nullable()->after('user_id');
            $table->string('foto', 255)->nullable()->after('no_hp');
            $table->text('riwayat_pendidikan')->nullable()->after('foto');
            $table->string('cv', 255)->nullable()->after('riwayat_pendidikan');
            $table->text('pengalaman_kerja')->nullable()->after('cv');
            $table->text('alamat')->nullable()->after('pengalaman_kerja');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropColumn([
                'no_hp',
                'foto',
                'riwayat_pendidikan',
                'cv',
                'pengalaman_kerja',
                'alamat',
            ]);
        });
    }
};
