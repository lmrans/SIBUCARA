<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\BuktiPekerjaan;
use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Notifikasi;
use App\Models\Panen;
use App\Models\Penjualan;
use App\Models\Pertanian;
use App\Models\Stok;
use App\Models\Tanaman;
use App\Models\TransaksiKeuangan;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ViewRenderingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string|null, 2: string}>
     */
    public static function halamanMandor(): array
    {
        return [
            'dashboard' => ['mandor.dashboard', null, 'Dashboard Mandor'],
            'pengajuan index' => ['mandor.pengajuan.index', null, 'Pengajuan Bergabung ke Pertanian'],
            'pengajuan create' => ['mandor.pengajuan.create', null, 'Ajukan Bergabung ke Pertanian'],
            'verifikasi pekerja index' => ['mandor.verifikasi-pekerja.index', null, 'Verifikasi Pendaftaran Pekerja'],
            'verifikasi pekerja show' => ['mandor.verifikasi-pekerja.show', 'verifikasi_pekerja', 'Periksa Pengajuan Pekerja'],
            'tanaman index' => ['mandor.tanaman.index', null, 'Data Tanaman Cabai Rawit'],
            'tanaman create' => ['mandor.tanaman.create', null, 'Tambah Tanaman'],
            'tanaman show' => ['mandor.tanaman.show', 'tanaman', 'Detail Tanaman'],
            'tanaman edit' => ['mandor.tanaman.edit', 'tanaman', 'Edit Tanaman'],
            'kegiatan index' => ['mandor.kegiatan.index', null, 'Kegiatan Budidaya'],
            'kegiatan create' => ['mandor.kegiatan.create', null, 'Tambah Kegiatan Budidaya'],
            'kegiatan show' => ['mandor.kegiatan.show', 'kegiatan', 'Detail Kegiatan Budidaya'],
            'kegiatan edit' => ['mandor.kegiatan.edit', 'kegiatan', 'Edit Kegiatan Budidaya'],
            'tugas index' => ['mandor.tugas.index', null, 'Tugas Pekerja'],
            'tugas create' => ['mandor.tugas.create', null, 'Buat Tugas Baru'],
            'tugas show' => ['mandor.tugas.show', 'tugas', 'Detail Tugas'],
            'tugas edit' => ['mandor.tugas.edit', 'tugas', 'Edit Tugas'],
            'jadwal index' => ['mandor.jadwal.index', null, 'Jadwal Kegiatan dan Pekerjaan'],
            'jadwal create' => ['mandor.jadwal.create', null, 'Tambah Jadwal'],
            'jadwal show' => ['mandor.jadwal.show', 'jadwal', 'Detail Jadwal'],
            'jadwal edit' => ['mandor.jadwal.edit', 'jadwal', 'Edit Jadwal'],
            'laporan index' => ['mandor.laporan.index', null, 'Laporan Pekerjaan'],
            'laporan show' => ['mandor.laporan.show', 'laporan', 'Detail Laporan Pekerjaan'],
            'monitoring' => ['mandor.monitoring-pekerjaan.index', null, 'Monitoring Pekerjaan'],
            'cuaca' => ['mandor.cuaca.index', null, 'Informasi Cuaca'],
            'stok index' => ['mandor.stok.index', null, 'Stok Pertanian'],
            'stok create' => ['mandor.stok.create', null, 'Tambah Stok'],
            'stok show' => ['mandor.stok.show', 'stok', 'Detail Stok'],
            'stok edit' => ['mandor.stok.edit', 'stok', 'Edit Stok'],
            'panen index' => ['mandor.panen.index', null, 'Data Panen'],
            'panen create' => ['mandor.panen.create', null, 'Tambah Panen'],
            'panen show' => ['mandor.panen.show', 'panen', 'Detail Panen'],
            'panen edit' => ['mandor.panen.edit', 'panen', 'Edit Panen'],
            'penjualan index' => ['mandor.penjualan.index', null, 'Data Penjualan'],
            'penjualan show' => ['mandor.penjualan.show', 'penjualan', 'Detail Penjualan'],
            'informasi keuangan' => ['mandor.informasi-keuangan.index', null, 'Informasi Keuangan'],
            'laporan pertanian' => ['mandor.laporan-pertanian.index', null, 'Laporan Pengelolaan Pertanian'],
            'notifikasi' => ['mandor.notifikasi.index', null, 'Notifikasi'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function siapkanDataMandor(): array
    {
        $mandor = User::factory()->mandor()->create();
        $pekerja = User::factory()->pekerja()->create();
        $calonPekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['lokasi' => 'Bandung']);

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
        $pengajuanPekerja = Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $calonPekerja->id,
            'status' => 'menunggu',
        ]);

        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
        ]);
        $jadwal = JadwalPekerjaan::factory()->create(['tugas_id' => $tugas->id]);
        $laporan = LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
        ]);
        BuktiPekerjaan::factory()->create(['laporan_id' => $laporan->id]);
        $stok = Stok::factory()->create(['pertanian_id' => $pertanian->id]);
        $panen = Panen::factory()->create(['tanaman_id' => $tanaman->id]);
        $penjualan = Penjualan::factory()->create(['panen_id' => $panen->id]);
        TransaksiKeuangan::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'jenis' => 'pemasukan',
        ]);
        Notifikasi::factory()->create(['user_id' => $mandor->id]);

        return array_merge(compact(
            'mandor',
            'tanaman',
            'kegiatan',
            'tugas',
            'jadwal',
            'laporan',
            'stok',
            'panen',
            'penjualan'
        ), [
            'verifikasi_pekerja' => $pengajuanPekerja,
        ]);
    }

    #[DataProvider('halamanMandor')]
    public function test_renders_mandor_page_with_data(string $routeName, ?string $recordKey, string $label): void
    {
        config()->set('services.openweathermap.key', null);

        $data = $this->siapkanDataMandor();
        $parameters = $recordKey === null ? [] : [$recordKey => $data[$recordKey]];

        $response = $this->actingAs($data['mandor'])->get(route($routeName, $parameters));

        $response
            ->assertOk()
            ->assertSee($label);
    }
}
