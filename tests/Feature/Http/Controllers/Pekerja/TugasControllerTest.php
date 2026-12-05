<?php

namespace Tests\Feature\Http\Controllers\Pekerja;

use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TugasControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Tugas}
     */
    private function pekerjaDanTugas(string $status = 'terjadwal', string $statusMembership = 'disetujui'): array
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create();

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => $statusMembership,
        ]);

        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => User::factory()->mandor()->create()->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas milik saya',
            'status' => $status,
        ]);

        return [$pekerja, $tugas];
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function statusYangDiizinkan(): array
    {
        return [
            'berlangsung' => ['berlangsung'],
            'selesai' => ['selesai'],
        ];
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function hasilPenyelesaian(): array
    {
        return [
            'selesai terlambat' => ['2026-12-01 12:01:00', 'Terlambat Diselesaikan', 'bg-yellow-100'],
            'selesai tepat waktu' => ['2026-12-01 12:00:00', 'Selesai Tepat Waktu', 'bg-green-100'],
        ];
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('pekerja.tugas.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_user_who_is_not_pekerja(): void
    {
        $mandor = User::factory()->mandor()->create();

        $this->actingAs($mandor)->get(route('pekerja.tugas.index'))->assertForbidden();

        $tugas = Tugas::factory()->create();
        $this->actingAs($mandor)
            ->put(route('pekerja.tugas.status', $tugas), ['status' => 'selesai'])
            ->assertForbidden();
    }

    public function test_index_hanya_menampilkan_tugas_milik_sendiri_yang_disetujui(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();

        $pekerjaLain = User::factory()->pekerja()->create();
        $pertanianLain = Pertanian::factory()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $pekerjaLain->id,
            'status' => 'disetujui',
        ]);
        $tanamanLain = Tanaman::factory()->create(['pertanian_id' => $pertanianLain->id]);
        $kegiatanLain = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanamanLain->id]);
        Tugas::factory()->create([
            'budidaya_id' => $kegiatanLain->id,
            'ditugaskan_ke' => $pekerjaLain->id,
            'judul_tugas' => 'Tugas orang lain',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.tugas.index'));

        $response
            ->assertOk()
            ->assertSee($tugas->judul_tugas)
            ->assertDontSee('Tugas orang lain');
    }

    public function test_index_tidak_menampilkan_tugas_dari_membership_yang_belum_disetujui(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas('terjadwal', 'menunggu');

        $response = $this->actingAs($pekerja)->get(route('pekerja.tugas.index'));

        $response
            ->assertOk()
            ->assertDontSee($tugas->judul_tugas);
    }

    public function test_index_menyembunyikan_tugas_yang_laporannya_sudah_disetujui(): void
    {
        [$pekerja, $tugasDisetujui] = $this->pekerjaDanTugas();
        $pertanianId = $tugasDisetujui->budidaya->tanaman->pertanian_id;
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanianId]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);
        $tugasRevisi = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas masih perlu revisi',
        ]);
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugasDisetujui->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => 'disetujui',
        ]);
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugasRevisi->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => 'revisi',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.tugas.index'));

        $response
            ->assertOk()
            ->assertDontSee($tugasDisetujui->judul_tugas)
            ->assertSee($tugasRevisi->judul_tugas);
    }

    public function test_show_menampilkan_detail_tugas_jadwal_dan_laporan(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();

        JadwalPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'keterangan' => 'Jadwal penyiraman',
            'waktu_mulai' => null,
            'waktu_selesai' => '10:00:00',
        ]);
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => 'revisi',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.tugas.show', $tugas));

        $response
            ->assertOk()
            ->assertSee('Detail Tugas')
            ->assertSee($tugas->judul_tugas)
            ->assertSee('Jadwal penyiraman')
            ->assertSee('Selesai 10:00')
            ->assertSee('Perlu Revisi');
    }

    #[DataProvider('hasilPenyelesaian')]
    public function test_show_menampilkan_status_waktu_penyelesaian_dengan_warna_yang_sesuai(
        string $selesaiPada,
        string $keterangan,
        string $warna
    ): void {
        [$pekerja, $tugas] = $this->pekerjaDanTugas('selesai');
        $tugas->update(['selesai_pada' => $selesaiPada]);
        JadwalPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'tanggal' => '2026-12-01',
            'waktu_selesai' => '12:00:00',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.tugas.show', $tugas));

        $response
            ->assertOk()
            ->assertSee($keterangan)
            ->assertSee($warna, false);
    }

    public function test_show_menolak_tugas_yang_tidak_ditugaskan_ke_pekerja(): void
    {
        [$pekerja] = $this->pekerjaDanTugas();
        $tugasLain = Tugas::factory()->create(['judul_tugas' => 'Tugas orang lain']);

        $response = $this->actingAs($pekerja)->get(route('pekerja.tugas.show', $tugasLain));

        $response->assertNotFound();
    }

    public function test_show_menolak_tugas_dari_membership_yang_belum_disetujui(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas('terjadwal', 'menunggu');

        $response = $this->actingAs($pekerja)->get(route('pekerja.tugas.show', $tugas));

        $response->assertNotFound();
    }

    #[DataProvider('statusYangDiizinkan')]
    public function test_pekerja_dapat_memperbarui_status_ke_status_yang_diizinkan(string $status): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();
        $this->travelTo(Carbon::parse('2026-12-05 14:30:00'));

        $response = $this->actingAs($pekerja)
            ->put(route('pekerja.tugas.status', $tugas), ['status' => $status]);

        $response->assertRedirect(route('pekerja.tugas.show', $tugas));

        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'status' => $status,
            'selesai_pada' => $status === 'selesai' ? now()->toDateTimeString() : null,
        ]);
    }

    public function test_menolak_status_terjadwal_karena_status_tersebut_ditentukan_oleh_mandor(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();

        $response = $this->actingAs($pekerja)
            ->put(route('pekerja.tugas.status', $tugas), ['status' => 'terjadwal']);

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'status' => 'terjadwal',
        ]);
    }

    public function test_status_wajib_diisi(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();

        $response = $this->actingAs($pekerja)
            ->put(route('pekerja.tugas.status', $tugas), []);

        $response->assertSessionHasErrors('status');
    }

    public function test_pekerja_tidak_dapat_mengubah_status_tugas_setelah_laporan_disetujui(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => 'disetujui',
        ]);

        $response = $this->actingAs($pekerja)
            ->put(route('pekerja.tugas.status', $tugas), ['status' => 'berlangsung']);

        $response->assertConflict();
        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'status' => 'terjadwal',
        ]);
    }

    public function test_tidak_dapat_memperbarui_tugas_orang_lain(): void
    {
        [$pekerja] = $this->pekerjaDanTugas();
        $tugasLain = Tugas::factory()->create();

        $response = $this->actingAs($pekerja)
            ->put(route('pekerja.tugas.status', $tugasLain), ['status' => 'selesai']);

        $response->assertNotFound();

        $this->assertDatabaseHas('tugas', [
            'id' => $tugasLain->id,
            'status' => 'terjadwal',
        ]);
    }

    public function test_tidak_ada_route_untuk_membuat_atau_mengelola_tugas_dan_jadwal(): void
    {
        $routeNames = [
            'pekerja.tugas.create',
            'pekerja.tugas.store',
            'pekerja.tugas.edit',
            'pekerja.tugas.update',
            'pekerja.tugas.destroy',
            'pekerja.jadwal.create',
            'pekerja.jadwal.store',
            'pekerja.jadwal.edit',
            'pekerja.jadwal.update',
            'pekerja.jadwal.destroy',
        ];

        foreach ($routeNames as $routeName) {
            $this->assertFalse(Route::has($routeName), $routeName.' tidak boleh tersedia untuk Pekerja.');
        }
    }
}
