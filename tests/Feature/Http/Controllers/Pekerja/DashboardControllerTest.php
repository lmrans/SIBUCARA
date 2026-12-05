<?php

namespace Tests\Feature\Http\Controllers\Pekerja;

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
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders_dashboard_for_pekerja(): void
    {
        $user = User::factory()->pekerja()->create(['name' => 'Pekerja Uji']);

        $response = $this->actingAs($user)->get(route('pekerja.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Dashboard Pekerja')
            ->assertSee('Anda belum terdaftar di pertanian manapun')
            ->assertSee('Belum ada lowongan pekerja yang tersedia untuk diajukan saat ini.')
            ->assertSee('Lihat Pengajuan Saya')
            ->assertDontSee('Jadwal Mendatang');
    }

    public function test_dashboard_menampilkan_ajakan_bergabung_ke_lahan_tersedia(): void
    {
        $pekerja = User::factory()->pekerja()->create();

        $lahan = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Tersedia',
            'lokasi' => 'Majene',
            'luas_lahan' => 2,
            'satuan_luas' => 'hektar',
            'deskripsi' => 'Lahan subur untuk budidaya cabai.',
            'menerima_pekerja' => true,
            'kuota_pekerja' => 3,
            'usia_pekerja_min' => 20,
            'usia_pekerja_max' => 40,
        ]);
        Membership::factory()->create([
            'pertanian_id' => $lahan->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Lahan yang bisa Anda ajukan')
            ->assertSee('Kebun Tersedia')
            ->assertSee('Majene')
            ->assertSee('2,00 ha')
            ->assertSee('1 anggota')
            ->assertSee('2 lowongan')
            ->assertSee('20–40 tahun')
            ->assertSee('Lahan subur untuk budidaya cabai.')
            ->assertSee('Lamar lahan ini')
            ->assertSee('Cari nama atau lokasi lahan...')
            ->assertSee(route('pekerja.pengajuan.create', ['pertanian_id' => $lahan->id]), false)
            ->assertSee('Ajukan Bergabung')
            ->assertSee(route('pekerja.pengajuan.create'), false)
            ->assertDontSee('Jadwal Mendatang');
    }

    public function test_dashboard_menampilkan_pengajuan_menunggu_dan_tetap_menawarkan_lahan_lain(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanianMenunggu = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Menunggu']);
        $pertanianAlternatif = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Alternatif',
            'menerima_pekerja' => true,
        ]);

        Membership::factory()->create([
            'pertanian_id' => $pertanianMenunggu->id,
            'user_id' => $pekerja->id,
            'status' => 'menunggu',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Pengajuan Anda ke')
            ->assertSee('Kebun Menunggu')
            ->assertSee('sedang menunggu verifikasi Mandor.')
            ->assertSee('Kebun Alternatif')
            ->assertViewHas(
                'lahanTersedia',
                fn ($lahanTersedia): bool => $lahanTersedia->pluck('id')->all() === [$pertanianAlternatif->id]
            )
            ->assertSee(route('pekerja.pengajuan.index'), false)
            ->assertSee(route('pekerja.pengajuan.create'), false)
            ->assertDontSee('Jadwal Mendatang');
    }

    public function test_dashboard_hides_closed_and_full_worker_recruitments(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $penuh = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Penuh',
            'menerima_pekerja' => true,
            'kuota_pekerja' => 1,
        ]);
        Membership::factory()->create([
            'pertanian_id' => $penuh->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'disetujui',
        ]);
        Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Ditutup',
            'menerima_pekerja' => false,
        ]);
        Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Masih Tersedia',
            'menerima_pekerja' => true,
            'kuota_pekerja' => 2,
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Kebun Masih Tersedia')
            ->assertDontSee('Kebun Penuh')
            ->assertDontSee('Kebun Ditutup');
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('pekerja.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_user_who_is_not_pekerja(): void
    {
        $user = User::factory()->mandor()->create();

        $response = $this->actingAs($user)->get(route('pekerja.dashboard'));

        $response->assertForbidden();
    }

    public function test_dashboard_hanya_menghitung_data_yang_tersedia_untuk_pekerja(): void
    {
        $pekerja = User::factory()->pekerja()->create();

        $this->buatTugasUntuk($pekerja, 'terjadwal');
        $this->buatTugasUntuk($pekerja, 'berlangsung');
        $tugasSelesai = $this->buatTugasUntuk($pekerja, 'selesai');
        $this->buatTugasUntuk($pekerja, 'terjadwal', 'menunggu');

        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugasSelesai->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => 'revisi',
        ]);
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugasSelesai->id,
            'pekerja_id' => $pekerja->id,
            'status_validasi' => 'disetujui',
        ]);

        Notifikasi::factory()->create([
            'user_id' => $pekerja->id,
            'status_baca' => 'belum_dibaca',
        ]);
        Notifikasi::factory()->create([
            'user_id' => $pekerja->id,
            'status_baca' => 'dibaca',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('tugasAktif', 2)
            ->assertViewHas('tugasSelesai', 1)
            ->assertViewHas('laporanPerluTindakLanjut', 1)
            ->assertViewHas('notifikasiBelumDibaca', 1)
            ->assertSee('Laporan Perlu Revisi');
    }

    public function test_dashboard_menampilkan_jadwal_mendatang_dan_status_pengajuan(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Bunga']);

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'menunggu',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $tugas = $this->buatTugasUntuk($pekerja, 'terjadwal', 'disetujui', 'Tugas besok');
        JadwalPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'tanggal' => now()->addDay()->toDateString(),
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('statuses', Membership::STATUSES)
            ->assertViewHas('jadwals', fn ($jadwals) => $jadwals->contains(
                fn ($jadwal) => $jadwal->tugas?->judul_tugas === 'Tugas besok'
            ))
            ->assertSee('Kebun Bunga')
            ->assertSee('Menunggu')
            ->assertSee('Tugas besok');
    }

    private function buatTugasUntuk(
        User $pekerja,
        string $status,
        string $statusMembership = 'disetujui',
        string $judulTugas = 'Tugas pekerja'
    ): Tugas {
        $pertanian = Pertanian::factory()->create();

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => $statusMembership,
        ]);

        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);

        return Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => $judulTugas,
            'status' => $status,
        ]);
    }
}
