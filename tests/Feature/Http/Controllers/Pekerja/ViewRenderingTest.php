<?php

namespace Tests\Feature\Http\Controllers\Pekerja;

use App\Models\BuktiPekerjaan;
use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Notifikasi;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ViewRenderingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string|null, 2: string}>
     */
    public static function halamanPekerja(): array
    {
        return [
            'dashboard' => ['pekerja.dashboard', null, 'Dashboard Pekerja'],
            'pengajuan index' => ['pekerja.pengajuan.index', null, 'Pengajuan Bergabung ke Pertanian'],
            'pengajuan create' => ['pekerja.pengajuan.create', null, 'Ajukan Bergabung ke Pertanian'],
            'tugas index' => ['pekerja.tugas.index', null, 'Tugas Saya'],
            'tugas show' => ['pekerja.tugas.show', 'tugas', 'Detail Tugas'],
            'jadwal index' => ['pekerja.jadwal.index', null, 'Jadwal Pekerjaan Saya'],
            'jadwal show' => ['pekerja.jadwal.show', 'jadwal', 'Detail Jadwal Pekerjaan'],
            'laporan index' => ['pekerja.laporan.index', null, 'Laporan Pekerjaan Saya'],
            'laporan create' => ['pekerja.laporan.create', null, 'Kirim Laporan Hasil Pekerjaan'],
            'laporan show' => ['pekerja.laporan.show', 'laporan', 'Detail Laporan Pekerjaan'],
            'notifikasi' => ['pekerja.notifikasi.index', null, 'Notifikasi Saya'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function siapkanDataPekerja(): array
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Bunga']);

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
        ]);
        $jadwal = JadwalPekerjaan::factory()->create(['tugas_id' => $tugas->id]);
        $laporan = LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
        ]);
        BuktiPekerjaan::factory()->create(['laporan_id' => $laporan->id]);
        Notifikasi::factory()->create(['user_id' => $pekerja->id]);

        return compact('pekerja', 'tugas', 'jadwal', 'laporan');
    }

    #[DataProvider('halamanPekerja')]
    public function test_renders_pekerja_page_with_data(string $routeName, ?string $recordKey, string $label): void
    {
        $data = $this->siapkanDataPekerja();
        $parameters = $recordKey === null ? [] : [$recordKey => $data[$recordKey]];

        $response = $this->actingAs($data['pekerja'])->get(route($routeName, $parameters));

        $response
            ->assertOk()
            ->assertSee($label);
    }

    public function test_schedule_index_displays_the_optional_time_range(): void
    {
        $data = $this->siapkanDataPekerja();

        $response = $this->actingAs($data['pekerja'])->get(route('pekerja.jadwal.index'));

        $response
            ->assertOk()
            ->assertSee('07:00 - 11:00');
    }

    public function test_tidak_ada_route_cuaca_dan_informasi_terintegrasi_untuk_pekerja(): void
    {
        $routeNames = [
            'pekerja.cuaca.index',
            'pekerja.informasi-keuangan.index',
            'pekerja.informasi-terintegrasi.index',
        ];

        foreach ($routeNames as $routeName) {
            $this->assertFalse(Route::has($routeName), $routeName.' tidak boleh tersedia untuk Pekerja.');
        }
    }
}
