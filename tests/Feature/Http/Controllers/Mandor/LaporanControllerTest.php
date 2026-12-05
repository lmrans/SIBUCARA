<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\BuktiPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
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
        $this->assertDatabaseHas('tugas', [
            'id' => $laporan->tugas_id,
            'status' => 'selesai',
            'selesai_pada' => $laporan->created_at->toDateTimeString(),
        ]);
    }

    public function test_mandor_dapat_melihat_ringkasan_laporan_berdasarkan_status(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan();
        $tugasLain = Tugas::factory()->create([
            'budidaya_id' => $laporan->tugas->budidaya_id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $laporan->pekerja_id,
        ]);
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugasLain->id,
            'pekerja_id' => $laporan->pekerja_id,
            'status_validasi' => 'revisi',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.laporan.index'));

        $response
            ->assertOk()
            ->assertViewHas('ringkasan', [
                'total' => 2,
                'menunggu' => 1,
                'revisi' => 1,
                'disetujui' => 0,
                'ditolak' => 0,
            ]);
    }

    public function test_penolakan_final_menutup_tugas_dan_mencegah_pekerja_membukanya_kembali(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan();
        $tugas = $laporan->tugas;
        $tugas->update(['status' => 'selesai', 'selesai_pada' => now()]);

        $this->actingAs($mandor)->put(route('mandor.laporan.update', $laporan), [
            'status_validasi' => 'ditolak',
            'catatan_validasi' => 'Bukti menunjukkan pekerjaan pada petak lain.',
        ])->assertRedirect(route('mandor.laporan.index'));

        $this->assertDatabaseHas('laporan_pekerjaans', [
            'id' => $laporan->id,
            'status_validasi' => 'ditolak',
            'divalidasi_oleh' => $mandor->id,
        ]);
        $this->assertDatabaseHas('tugas', ['id' => $tugas->id, 'status' => 'ditutup', 'selesai_pada' => null]);
        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $laporan->pekerja_id,
            'jenis' => 'laporan_ditolak',
            'status_baca' => 'belum_dibaca',
        ]);

        $this->get(route('mandor.laporan.show', $laporan))->assertOk()->assertSee('Buat tugas baru');

        $this->actingAs($laporan->pekerja)
            ->get(route('pekerja.laporan.show', $laporan))
            ->assertOk()
            ->assertSee('Tugas telah ditutup')
            ->assertSee('Bukti menunjukkan pekerjaan pada petak lain.')
            ->assertDontSee(route('pekerja.laporan.edit', $laporan));

        $this->get(route('pekerja.tugas.index'))->assertOk()->assertDontSee(route('pekerja.tugas.show', $tugas));
        $this->put(route('pekerja.tugas.status', $tugas), ['status' => 'berlangsung'])->assertConflict();
        $this->post(route('pekerja.laporan.store'), [
            'tugas_id' => $tugas->id,
            'tanggal_laporan' => '2026-11-12',
            'deskripsi' => 'Laporan kedua.',
        ])->assertSessionHasErrors('tugas_id');
        $this->assertDatabaseCount('laporan_pekerjaans', 1);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function keputusanYangMemerlukanCatatan(): array
    {
        return [
            'revisi' => ['revisi'],
            'penolakan final' => ['ditolak'],
        ];
    }

    #[DataProvider('keputusanYangMemerlukanCatatan')]
    public function test_mandor_wajib_mengisi_catatan_untuk_revisi_atau_penolakan(string $status): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan();

        $response = $this->actingAs($mandor)->put(route('mandor.laporan.update', $laporan), [
            'status_validasi' => $status,
            'catatan_validasi' => '',
        ]);

        $response->assertSessionHasErrors('catatan_validasi');
        $this->assertDatabaseHas('laporan_pekerjaans', [
            'id' => $laporan->id,
            'status_validasi' => 'menunggu',
        ]);
    }

    public function test_mandor_dapat_mengekspor_catatan_kerja_pertanian_yang_dikelola(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan();
        $pertanianId = $laporan->tugas->budidaya->tanaman->pertanian_id;

        $response = $this->actingAs($mandor)->get(route('mandor.laporan.pdf', [
            'pertanian_id' => $pertanianId,
        ]));

        $response
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_mandor_tidak_dapat_mengekspor_catatan_pertanian_yang_tidak_dikelola(): void
    {
        [$mandor] = $this->mandorDanLaporan();
        $pertanianLain = Pertanian::factory()->create();

        $response = $this->actingAs($mandor)->get(route('mandor.laporan.pdf', [
            'pertanian_id' => $pertanianLain->id,
        ]));

        $response->assertNotFound();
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
        BuktiPekerjaan::factory()->create([
            'laporan_id' => $laporan->id,
            'nama_file' => 'bukti-lahan.jpg',
            'path_file' => 'bukti-pekerjaan/bukti-lahan.jpg',
            'tipe_file' => 'image/jpeg',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.laporan.show', $laporan));

        $response
            ->assertOk()
            ->assertSee('Terima Laporan')
            ->assertSee('Minta Revisi')
            ->assertSee('Tolak Final')
            ->assertSee('bukti-lahan.jpg')
            ->assertSee('Lihat');
    }

    public function test_detail_laporan_tervalidasi_tidak_menampilkan_form_validasi(): void
    {
        [$mandor, $laporan] = $this->mandorDanLaporan('revisi');

        $response = $this->actingAs($mandor)->get(route('mandor.laporan.show', $laporan));

        $response
            ->assertOk()
            ->assertSee('Menunggu pekerja memperbaiki dan mengirim ulang laporan.')
            ->assertDontSee('Terima Laporan');
    }
}
