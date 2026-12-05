<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\Lahan;
use App\Models\LaporanPekerjaan;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: KegiatanBudidaya, 2: User}
     */
    private function mandorKegiatanDanPekerja(): array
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

        return [$mandor, $kegiatan, $pekerja];
    }

    public function test_mandor_membuat_tugas_dengan_status_terjadwal(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();

        $response = $this->actingAs($mandor)->post(route('mandor.tugas.store'), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas baru',
            'deskripsi' => 'Deskripsi tugas',
            'prioritas' => 'sedang',
            'status' => 'selesai',
        ]);

        $response->assertRedirect(route('mandor.tugas.index', [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
        ]));

        $this->assertDatabaseHas('tugas', [
            'judul_tugas' => 'Tugas baru',
            'status' => 'terjadwal',
        ]);
    }

    public function test_mandor_membuat_tugas_dengan_beberapa_jadwal_dan_waktu_opsional(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();

        $response = $this->actingAs($mandor)->post(route('mandor.tugas.store'), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Pemupukan dua tahap',
            'deskripsi' => 'Pupuk sesuai jadwal.',
            'prioritas' => 'sedang',
            'jadwals' => [
                [
                    'tanggal' => '2026-12-10',
                    'waktu_mulai' => '08:30',
                    'waktu_selesai' => '10:00',
                    'keterangan' => 'Pemupukan tahap pertama',
                ],
                [
                    'tanggal' => '2026-12-12',
                    'waktu_mulai' => '',
                    'waktu_selesai' => '',
                    'keterangan' => '',
                ],
            ],
        ]);

        $response->assertRedirect(route('mandor.tugas.index', [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
        ]));

        $tugas = Tugas::where('judul_tugas', 'Pemupukan dua tahap')->firstOrFail();
        $this->assertDatabaseHas('jadwal_pekerjaans', [
            'tugas_id' => $tugas->id,
            'waktu_mulai' => '08:30:00',
            'waktu_selesai' => '10:00:00',
            'keterangan' => 'Pemupukan tahap pertama',
        ]);
        $this->assertSame(
            '2026-12-10',
            $tugas->jadwalPekerjaans()->where('keterangan', 'Pemupukan tahap pertama')->firstOrFail()->tanggal->toDateString()
        );
        $this->assertDatabaseHas('jadwal_pekerjaans', [
            'tugas_id' => $tugas->id,
            'waktu_mulai' => null,
            'waktu_selesai' => null,
        ]);
        $this->assertSame(
            '2026-12-12',
            $tugas->jadwalPekerjaans()->whereNull('waktu_mulai')->firstOrFail()->tanggal->toDateString()
        );
    }

    public function test_mandor_memperbarui_menambah_dan_menghapus_jadwal_dari_form_tugas(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
        ]);
        $jadwalDipertahankan = JadwalPekerjaan::factory()->create(['tugas_id' => $tugas->id]);
        $jadwalDihapus = JadwalPekerjaan::factory()->create(['tugas_id' => $tugas->id]);

        $response = $this->actingAs($mandor)->put(route('mandor.tugas.update', $tugas), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => $tugas->judul_tugas,
            'deskripsi' => $tugas->deskripsi,
            'prioritas' => $tugas->prioritas,
            'jadwals' => [
                [
                    'id' => $jadwalDipertahankan->id,
                    'tanggal' => '2026-12-14',
                    'waktu_mulai' => '',
                    'waktu_selesai' => '',
                    'keterangan' => 'Jadwal yang diperbarui',
                ],
                [
                    'id' => '',
                    'tanggal' => '2026-12-16',
                    'waktu_mulai' => '09:00',
                    'waktu_selesai' => '',
                    'keterangan' => 'Jadwal tambahan',
                ],
            ],
        ]);

        $response->assertRedirect(route('mandor.tugas.index', [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
        ]));
        $this->assertDatabaseHas('jadwal_pekerjaans', [
            'id' => $jadwalDipertahankan->id,
            'waktu_mulai' => null,
            'keterangan' => 'Jadwal yang diperbarui',
        ]);
        $this->assertSame('2026-12-14', $jadwalDipertahankan->fresh()->tanggal->toDateString());
        $this->assertDatabaseMissing('jadwal_pekerjaans', ['id' => $jadwalDihapus->id]);
        $this->assertDatabaseHas('jadwal_pekerjaans', [
            'tugas_id' => $tugas->id,
            'waktu_mulai' => '09:00:00',
            'keterangan' => 'Jadwal tambahan',
        ]);
        $this->assertSame(
            '2026-12-16',
            $tugas->jadwalPekerjaans()->where('keterangan', 'Jadwal tambahan')->firstOrFail()->tanggal->toDateString()
        );
    }

    public function test_mandor_dapat_menghapus_semua_jadwal_dari_form_tugas(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
        ]);
        JadwalPekerjaan::factory()->create(['tugas_id' => $tugas->id]);

        $response = $this->actingAs($mandor)->put(route('mandor.tugas.update', $tugas), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => $tugas->judul_tugas,
            'deskripsi' => $tugas->deskripsi,
            'prioritas' => $tugas->prioritas,
            'jadwals_present' => '1',
        ]);

        $response->assertRedirect(route('mandor.tugas.index', [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
        ]));
        $this->assertDatabaseCount('jadwal_pekerjaans', 0);
    }

    public function test_rejects_jadwal_id_from_another_task_and_time_without_date(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
        ]);
        $tugasLain = Tugas::factory()->create();
        $jadwalLain = JadwalPekerjaan::factory()->create(['tugas_id' => $tugasLain->id]);

        $response = $this->actingAs($mandor)->put(route('mandor.tugas.update', $tugas), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => $tugas->judul_tugas,
            'deskripsi' => $tugas->deskripsi,
            'prioritas' => $tugas->prioritas,
            'jadwals' => [
                [
                    'id' => $jadwalLain->id,
                    'tanggal' => '2026-12-14',
                    'waktu_mulai' => '',
                    'waktu_selesai' => '',
                    'keterangan' => '',
                ],
                [
                    'id' => '',
                    'tanggal' => '',
                    'waktu_mulai' => '09:00',
                    'waktu_selesai' => '',
                    'keterangan' => '',
                ],
            ],
        ]);

        $response->assertSessionHasErrors([
            'jadwals.0.id',
            'jadwals.1.tanggal',
        ]);
        $this->assertDatabaseHas('jadwal_pekerjaans', ['id' => $jadwalLain->id]);
        $this->assertDatabaseMissing('jadwal_pekerjaans', [
            'tugas_id' => $tugas->id,
            'tanggal' => '2026-12-14',
        ]);
    }

    public function test_mandor_tidak_dapat_mengubah_status_tugas(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
            'status' => 'terjadwal',
        ]);

        $response = $this->actingAs($mandor)->put(route('mandor.tugas.update', $tugas), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas diubah',
            'deskripsi' => 'Deskripsi diubah',
            'prioritas' => 'tinggi',
            'status' => 'selesai',
        ]);

        $response->assertRedirect(route('mandor.tugas.index', [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
        ]));

        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'judul_tugas' => 'Tugas diubah',
            'status' => 'terjadwal',
        ]);
    }

    public function test_form_tugas_tidak_memiliki_field_status(): void
    {
        [$mandor] = $this->mandorKegiatanDanPekerja();

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.create'));

        $response
            ->assertOk()
            ->assertSee('name="pertanian_id"', false)
            ->assertSee('Jadwal Pelaksanaan')
            ->assertSee('Tambah Tanggal')
            ->assertDontSee('name="status"');
    }

    public function test_index_mencari_dan_memfilter_tugas_hanya_di_pertanian_terpilih(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $pertanianId = $kegiatan->tanaman->pertanian_id;
        $tugasCocok = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Penyiraman padi pagi',
            'status' => 'berlangsung',
            'prioritas' => 'tinggi',
        ]);
        Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Penyiraman padi sore',
            'status' => 'selesai',
            'prioritas' => 'tinggi',
        ]);

        $pertanianLain = Pertanian::factory()->create();
        $pekerjaLain = User::factory()->pekerja()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $pekerjaLain->id,
            'status' => 'disetujui',
        ]);
        $tanamanLain = Tanaman::factory()->create(['pertanian_id' => $pertanianLain->id]);
        $kegiatanLain = KegiatanBudidaya::factory()->create([
            'tanaman_id' => $tanamanLain->id,
            'nama_kegiatan' => 'Penyiraman pertanian lain',
        ]);
        Tugas::factory()->create([
            'budidaya_id' => $kegiatanLain->id,
            'ditugaskan_ke' => $pekerjaLain->id,
            'judul_tugas' => 'Penyiraman padi luar',
            'status' => 'berlangsung',
            'prioritas' => 'tinggi',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.index', [
            'pertanian_id' => $pertanianId,
            'search' => 'Penyiraman',
            'status' => 'berlangsung',
            'prioritas' => 'tinggi',
        ]));

        $response
            ->assertOk()
            ->assertSee($tugasCocok->judul_tugas)
            ->assertDontSee('Penyiraman padi sore')
            ->assertDontSee('Penyiraman padi luar')
            ->assertSee('Ringkasan Tugas')
            ->assertViewHas('ringkasan', [
                'terjadwal' => 0,
                'berlangsung' => 1,
                'selesai' => 1,
                'ditutup' => 0,
                'total' => 2,
            ]);
    }

    public function test_index_tidak_menggabungkan_tugas_saat_pertanian_belum_dipilih(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas pertanian pertama',
        ]);

        Membership::factory()->create([
            'pertanian_id' => Pertanian::factory()->create()->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.index'));

        $response
            ->assertOk()
            ->assertSee('Pilih pertanian untuk melihat dan mengelola tugasnya.')
            ->assertDontSee($tugas->judul_tugas);
    }

    public function test_index_menolak_pertanian_yang_tidak_menjadi_keanggotaan_aktif(): void
    {
        [$mandor] = $this->mandorKegiatanDanPekerja();
        $pertanianLain = Pertanian::factory()->create();

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.index', [
            'pertanian_id' => $pertanianLain->id,
        ]));

        $response->assertNotFound();
    }

    public function test_create_hanya_menampilkan_kegiatan_dan_pekerja_pertanian_terpilih(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $pertanianLain = Pertanian::factory()->create();
        $pekerjaLain = User::factory()->pekerja()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $pekerjaLain->id,
            'status' => 'disetujui',
        ]);
        $tanamanLain = Tanaman::factory()->create(['pertanian_id' => $pertanianLain->id]);
        $kegiatanLain = KegiatanBudidaya::factory()->create([
            'tanaman_id' => $tanamanLain->id,
            'nama_kegiatan' => 'Kegiatan pertanian lain',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.create', [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
        ]));

        $response
            ->assertOk()
            ->assertSee($kegiatan->nama_kegiatan)
            ->assertSee($pekerja->name)
            ->assertDontSee($kegiatanLain->nama_kegiatan)
            ->assertDontSee($pekerjaLain->name);
    }

    public function test_create_membedakan_kegiatan_serupa_dengan_jenis_tanaman_lahan_dan_tanggal(): void
    {
        [$mandor, $kegiatan] = $this->mandorKegiatanDanPekerja();
        $pertanianId = $kegiatan->tanaman->pertanian_id;
        $lahanPertama = Lahan::create([
            'pertanian_id' => $pertanianId,
            'kode_lahan' => 'A-01',
        ]);
        $lahanKedua = Lahan::create([
            'pertanian_id' => $pertanianId,
            'kode_lahan' => 'B-02',
        ]);

        $kegiatan->tanaman->update([
            'nama_tanaman' => 'Cabai Rawit',
            'jenis' => 'Rawit Merah',
            'lahan_id' => $lahanPertama->id,
            'jumlah' => 80,
            'tanggal_tanam' => '2026-11-01',
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Daun sehat',
        ]);
        $kegiatan->update([
            'nama_kegiatan' => 'Perawatan Tanaman',
            'tanggal' => '2026-12-05',
            'status' => 'berlangsung',
            'deskripsi' => 'Pengecekan pertumbuhan',
        ]);

        $tanamanKedua = Tanaman::factory()->create([
            'pertanian_id' => $pertanianId,
            'lahan_id' => $lahanKedua->id,
            'nama_tanaman' => 'Cabai Rawit',
            'jenis' => 'Rawit Hijau',
        ]);
        $kegiatanSerupa = KegiatanBudidaya::factory()->create([
            'tanaman_id' => $tanamanKedua->id,
            'nama_kegiatan' => 'Perawatan Tanaman',
            'tanggal' => '2026-12-10',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.create', [
            'pertanian_id' => $pertanianId,
        ]));

        $response
            ->assertOk()
            ->assertSee('#'.$kegiatan->id.' - Perawatan Tanaman')
            ->assertSee('Rawit Merah')
            ->assertSee('A-01')
            ->assertSee('05/12/2026')
            ->assertSee('#'.$kegiatanSerupa->id.' - Perawatan Tanaman')
            ->assertSee('Rawit Hijau')
            ->assertSee('B-02')
            ->assertSee('10/12/2026')
            ->assertSee('Objek pekerjaan')
            ->assertSee('Deskripsi kegiatan')
            ->assertSee('Kondisi tanaman');
    }

    public function test_create_memberi_tahu_mandor_jika_pertanian_belum_memiliki_kegiatan(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.create', [
            'pertanian_id' => $pertanian->id,
        ]));

        $response
            ->assertOk()
            ->assertSee('Belum ada kegiatan budidaya pada pertanian ini.')
            ->assertSee('Minta pemilik menambahkan kegiatan terlebih dahulu.');
    }

    public function test_mandor_tidak_dapat_membuat_tugas_dengan_kegiatan_dari_pertanian_lain(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $pertanianLain = Pertanian::factory()->create();
        $pekerjaLain = User::factory()->pekerja()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $pekerjaLain->id,
            'status' => 'disetujui',
        ]);
        $tanamanLain = Tanaman::factory()->create(['pertanian_id' => $pertanianLain->id]);
        $kegiatanLain = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanamanLain->id]);

        $response = $this->actingAs($mandor)->post(route('mandor.tugas.store'), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatanLain->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas lintas pertanian',
            'prioritas' => 'sedang',
        ]);

        $response->assertSessionHasErrors('budidaya_id');

        $this->assertDatabaseMissing('tugas', [
            'judul_tugas' => 'Tugas lintas pertanian',
        ]);
    }

    public function test_mandor_tidak_dapat_menugaskan_pekerja_dari_pertanian_lain(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $pertanianLain = Pertanian::factory()->create();
        $pekerjaLain = User::factory()->pekerja()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $pekerjaLain->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->post(route('mandor.tugas.store'), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerjaLain->id,
            'judul_tugas' => 'Tugas untuk pekerja lain',
            'prioritas' => 'sedang',
        ]);

        $response->assertSessionHasErrors('ditugaskan_ke');

        $this->assertDatabaseMissing('tugas', [
            'judul_tugas' => 'Tugas untuk pekerja lain',
        ]);
    }

    public function test_mandor_tidak_dapat_memindahkan_tugas_ke_pertanian_lain(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas tetap di pertanian awal',
        ]);

        $pertanianLain = Pertanian::factory()->create();
        $pekerjaLain = User::factory()->pekerja()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $pekerjaLain->id,
            'status' => 'disetujui',
        ]);
        $tanamanLain = Tanaman::factory()->create(['pertanian_id' => $pertanianLain->id]);
        $kegiatanLain = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanamanLain->id]);

        $response = $this->actingAs($mandor)->put(route('mandor.tugas.update', $tugas), [
            'pertanian_id' => $kegiatan->tanaman->pertanian_id,
            'budidaya_id' => $kegiatanLain->id,
            'ditugaskan_ke' => $pekerjaLain->id,
            'judul_tugas' => 'Tugas dipindah',
            'prioritas' => 'tinggi',
        ]);

        $response->assertSessionHasErrors('budidaya_id');

        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'budidaya_id' => $kegiatan->id,
            'judul_tugas' => 'Tugas tetap di pertanian awal',
        ]);
    }

    public function test_show_menolak_tugas_dari_pertanian_tanpa_keanggotaan_aktif(): void
    {
        [$mandor] = $this->mandorKegiatanDanPekerja();
        $pertanianLain = Pertanian::factory()->create();
        $pekerjaLain = User::factory()->pekerja()->create();
        $tanamanLain = Tanaman::factory()->create(['pertanian_id' => $pertanianLain->id]);
        $kegiatanLain = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanamanLain->id]);
        $tugasLain = Tugas::factory()->create([
            'budidaya_id' => $kegiatanLain->id,
            'ditugaskan_ke' => $pekerjaLain->id,
            'judul_tugas' => 'Tugas pertanian lain',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.show', $tugasLain));

        $response->assertNotFound();
    }

    public function test_detail_menampilkan_pertanian_jadwal_dan_laporan_progres(): void
    {
        [$mandor, $kegiatan, $pekerja] = $this->mandorKegiatanDanPekerja();
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Pemupukan tanaman',
        ]);
        JadwalPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'tanggal' => '2026-04-15',
            'keterangan' => 'Pemupukan tahap awal',
        ]);
        LaporanPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'pekerja_id' => $pekerja->id,
            'deskripsi' => 'Pupuk sudah diberikan pada tanaman.',
            'status_validasi' => 'menunggu',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.tugas.show', $tugas));

        $response
            ->assertOk()
            ->assertSee('Detail Tugas')
            ->assertSee($tugas->judul_tugas)
            ->assertSee($kegiatan->tanaman->pertanian->nama_pertanian)
            ->assertSee('Pemupukan tahap awal')
            ->assertSee('Pupuk sudah diberikan pada tanaman.')
            ->assertSee('Batas penilaian penyelesaian mengikuti akhir jadwal terakhir');
    }
}
