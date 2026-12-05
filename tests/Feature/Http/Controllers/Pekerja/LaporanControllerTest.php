<?php

namespace Tests\Feature\Http\Controllers\Pekerja;

use App\Models\BuktiPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Tugas}
     */
    private function pekerjaDanTugas(string $judulTugas = 'Tugas milik saya'): array
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create();

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => $judulTugas,
        ]);

        return [$pekerja, $tugas];
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('pekerja.laporan.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_user_who_is_not_pekerja(): void
    {
        $mandor = User::factory()->mandor()->create();

        $this->actingAs($mandor)->get(route('pekerja.laporan.index'))->assertForbidden();
        $this->actingAs($mandor)->get(route('pekerja.laporan.create'))->assertForbidden();
        $this->actingAs($mandor)->post(route('pekerja.laporan.store'), [])->assertForbidden();
    }

    public function test_index_hanya_menampilkan_laporan_milik_sendiri(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
        ]);

        $pekerjaLain = User::factory()->pekerja()->create();
        $tugasLain = Tugas::factory()->create(['judul_tugas' => 'Tugas orang lain']);
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugasLain->id,
            'pekerja_id' => $pekerjaLain->id,
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.laporan.index'));

        $response
            ->assertOk()
            ->assertSee($tugas->judul_tugas)
            ->assertDontSee('Tugas orang lain');
    }

    public function test_create_form_hanya_menawarkan_tugas_yang_ditugaskan_ke_pekerja(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();
        $pekerjaLain = User::factory()->pekerja()->create();
        $this->pekerjaDanTugasFor($pekerjaLain, 'Tugas orang lain');

        $response = $this->actingAs($pekerja)->get(route('pekerja.laporan.create'));

        $response
            ->assertOk()
            ->assertSee($tugas->judul_tugas)
            ->assertDontSee('Tugas orang lain');
    }

    public function test_create_tidak_menawarkan_tugas_yang_laporannya_sudah_dikirim(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => 'menunggu',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.laporan.create'));

        $response
            ->assertOk()
            ->assertDontSee($tugas->judul_tugas)
            ->assertSee('Belum ada tugas yang dapat dikirimi laporan.');
    }

    public function test_menyimpan_laporan_beserta_bukti_pekerjaan(): void
    {
        Storage::fake('public');

        [$pekerja, $tugas] = $this->pekerjaDanTugas();

        $response = $this->actingAs($pekerja)->post(route('pekerja.laporan.store'), [
            'tugas_id' => $tugas->id,
            'tanggal_laporan' => '2026-11-29',
            'deskripsi' => 'Selesai menyiram tanaman',
            'bukti' => [
                UploadedFile::fake()->create('bukti.jpg', 10, 'image/jpeg'),
            ],
        ]);

        $laporan = LaporanPekerjaan::query()->firstOrFail();

        $response->assertRedirect(route('pekerja.laporan.show', $laporan));

        $this->assertDatabaseHas('laporan_pekerjaans', [
            'id' => $laporan->id,
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'tanggal_laporan' => '2026-11-29 00:00:00',
            'deskripsi' => 'Selesai menyiram tanaman',
            'status_validasi' => 'menunggu',
        ]);
        $this->assertDatabaseHas('bukti_pekerjaans', [
            'laporan_id' => $laporan->id,
            'nama_file' => 'bukti.jpg',
            'tipe_file' => 'image/jpeg',
        ]);

        Storage::disk('public')->assertExists($laporan->buktiPekerjaans()->firstOrFail()->path_file);
    }

    public function test_menyimpan_laporan_tanpa_bukti(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();

        $response = $this->actingAs($pekerja)->post(route('pekerja.laporan.store'), [
            'tugas_id' => $tugas->id,
            'tanggal_laporan' => '2026-11-29',
            'deskripsi' => 'Laporan tanpa bukti',
        ]);

        $response->assertRedirect(route('pekerja.laporan.show', LaporanPekerjaan::query()->firstOrFail()));

        $this->assertDatabaseHas('laporan_pekerjaans', [
            'pekerja_id' => $pekerja->id,
            'deskripsi' => 'Laporan tanpa bukti',
        ]);
        $this->assertDatabaseCount('bukti_pekerjaans', 0);
    }

    public function test_pekerja_dapat_memperbaiki_dan_mengirim_ulang_laporan_revisi(): void
    {
        Storage::fake('public');
        [$pekerja, $tugas] = $this->pekerjaDanTugas();
        $mandor = User::factory()->mandor()->create();
        $laporan = LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'deskripsi' => 'Laporan awal',
            'status_validasi' => 'revisi',
            'catatan_validasi' => 'Tambahkan foto hasil pemupukan.',
            'divalidasi_oleh' => $mandor->id,
            'tanggal_validasi' => '2026-12-01',
        ]);
        $buktiLama = BuktiPekerjaan::factory()->create([
            'laporan_id' => $laporan->id,
            'path_file' => 'bukti-pekerjaan/bukti-lama.jpg',
        ]);

        $response = $this->actingAs($pekerja)->put(route('pekerja.laporan.update', $laporan), [
            'tugas_id' => $tugas->id,
            'tanggal_laporan' => '2026-12-03',
            'deskripsi' => 'Laporan sudah diperbaiki',
            'bukti' => [
                UploadedFile::fake()->create('bukti-baru.jpg', 10, 'image/jpeg'),
            ],
        ]);

        $response->assertRedirect(route('pekerja.laporan.show', $laporan));
        $this->assertDatabaseHas('laporan_pekerjaans', [
            'id' => $laporan->id,
            'status_validasi' => 'menunggu',
            'deskripsi' => 'Laporan sudah diperbaiki',
            'catatan_validasi' => null,
            'divalidasi_oleh' => null,
            'tanggal_validasi' => null,
        ]);
        $this->assertDatabaseHas('bukti_pekerjaans', [
            'id' => $buktiLama->id,
            'laporan_id' => $laporan->id,
            'ditambahkan_saat_revisi' => false,
        ]);
        $this->assertDatabaseHas('bukti_pekerjaans', [
            'laporan_id' => $laporan->id,
            'nama_file' => 'bukti-baru.jpg',
            'ditambahkan_saat_revisi' => true,
        ]);
        Storage::disk('public')->assertExists($laporan->buktiPekerjaans()->latest('id')->firstOrFail()->path_file);
        $this->get(route('pekerja.laporan.show', $laporan))->assertOk()->assertSee('Ditambahkan saat revisi');
    }

    public function test_menolak_payload_kosong(): void
    {
        [$pekerja] = $this->pekerjaDanTugas();

        $response = $this->actingAs($pekerja)->post(route('pekerja.laporan.store'), []);

        $response->assertSessionHasErrors(['tugas_id', 'tanggal_laporan', 'deskripsi']);

        $this->assertDatabaseCount('laporan_pekerjaans', 0);
    }

    public function test_menolak_tugas_yang_tidak_ditugaskan_ke_pekerja(): void
    {
        [$pekerja] = $this->pekerjaDanTugas();
        $pekerjaLain = User::factory()->pekerja()->create();
        [, $tugasLain] = $this->pekerjaDanTugasFor($pekerjaLain, 'Tugas orang lain');

        $response = $this->actingAs($pekerja)->post(route('pekerja.laporan.store'), [
            'tugas_id' => $tugasLain->id,
            'tanggal_laporan' => '2026-11-29',
            'deskripsi' => 'Laporan untuk tugas orang lain',
        ]);

        $response->assertSessionHasErrors('tugas_id');

        $this->assertDatabaseCount('laporan_pekerjaans', 0);
    }

    public function test_menolak_bukti_dengan_format_tidak_diizinkan(): void
    {
        Storage::fake('public');

        [$pekerja, $tugas] = $this->pekerjaDanTugas();

        $response = $this->actingAs($pekerja)->post(route('pekerja.laporan.store'), [
            'tugas_id' => $tugas->id,
            'tanggal_laporan' => '2026-11-29',
            'deskripsi' => 'Laporan dengan bukti tidak valid',
            'bukti' => [
                UploadedFile::fake()->create('bukti.txt', 10, 'text/plain'),
            ],
        ]);

        $response->assertSessionHasErrors('bukti.0');

        $this->assertDatabaseCount('laporan_pekerjaans', 0);
        $this->assertDatabaseCount('bukti_pekerjaans', 0);
    }

    public function test_show_menampilkan_laporan_dan_bukti_milik_sendiri(): void
    {
        [$pekerja, $tugas] = $this->pekerjaDanTugas();
        $laporan = LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'deskripsi' => 'Laporan saya',
        ]);
        BuktiPekerjaan::factory()->create([
            'laporan_id' => $laporan->id,
            'nama_file' => 'foto-bukti.jpg',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.laporan.show', $laporan));

        $response
            ->assertOk()
            ->assertSee('Detail Laporan Pekerjaan')
            ->assertSee('Laporan saya')
            ->assertSee('foto-bukti.jpg');
    }

    public function test_show_menolak_laporan_orang_lain(): void
    {
        [$pekerja] = $this->pekerjaDanTugas();
        $laporan = LaporanPekerjaan::factory()->create();

        $response = $this->actingAs($pekerja)->get(route('pekerja.laporan.show', $laporan));

        $response->assertNotFound();
    }

    public function test_pekerja_hanya_mendapat_route_edit_dan_update_untuk_revisi(): void
    {
        $routeNames = [
            'pekerja.laporan.destroy',
        ];

        foreach ($routeNames as $routeName) {
            $this->assertFalse(Route::has($routeName), $routeName.' tidak boleh tersedia untuk Pekerja.');
        }

        $this->assertTrue(Route::has('pekerja.laporan.edit'));
        $this->assertTrue(Route::has('pekerja.laporan.update'));
    }

    /**
     * @return array{0: User, 1: Tugas}
     */
    private function pekerjaDanTugasFor(User $pekerja, string $judulTugas): array
    {
        $pertanian = Pertanian::factory()->create();

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => $judulTugas,
        ]);

        return [$pekerja, $tugas];
    }
}
