<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\KegiatanBudidaya;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: LaporanPekerjaan}
     */
    private function mandorDanLaporan(string $statusValidasi = 'menunggu'): array
    {
        $mandor = User::factory()->mandor()->create();
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create();

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
        ]);
        $laporan = LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => $statusValidasi,
        ]);

        return [$mandor, $laporan];
    }

    public function test_mandor_memvalidasi_laporan_yang_masih_menunggu(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan();

        $response = $this->actingAs($mandor)->put(
            route('mandor.laporan.update', $laporan),
            ['status_validasi' => 'disetujui', 'catatan_validasi' => 'Baik']
        );

        $response->assertRedirect(route('mandor.laporan.index'));

        $this->assertDatabaseHas('laporan_pekerjaans', [
            'id' => $laporan->id,
            'status_validasi' => 'disetujui',
            'catatan_validasi' => 'Baik',
            'divalidasi_oleh' => $mandor->id,
        ]);
    }

    public function test_mandor_tidak_dapat_menimpa_validasi_laporan(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan('disetujui');

        $response = $this->actingAs($mandor)->put(
            route('mandor.laporan.update', $laporan),
            ['status_validasi' => 'menunggu', 'catatan_validasi' => 'Diubah']
        );

        $response->assertConflict();

        $this->assertDatabaseHas('laporan_pekerjaans', [
            'id' => $laporan->id,
            'status_validasi' => 'disetujui',
        ]);
    }

    public function test_detail_laporan_menunggu_tidak_menawarkan_status_menunggu(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan();

        $response = $this->actingAs($mandor)->get(route('mandor.laporan.show', $laporan));

        $response
            ->assertOk()
            ->assertSee('Simpan Validasi')
            ->assertDontSee('<option value="menunggu"', false);
    }

    public function test_detail_laporan_tervalidasi_tidak_menampilkan_form_validasi(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan('revisi');

        $response = $this->actingAs($mandor)->get(route('mandor.laporan.show', $laporan));

        $response
            ->assertOk()
            ->assertSee('Laporan ini sudah divalidasi.')
            ->assertDontSee('Simpan Validasi');
    }
}
