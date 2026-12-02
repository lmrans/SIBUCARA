<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\KegiatanBudidaya;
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
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas baru',
            'deskripsi' => 'Deskripsi tugas',
            'prioritas' => 'sedang',
            'status' => 'selesai',
        ]);

        $response->assertRedirect(route('mandor.tugas.index'));

        $this->assertDatabaseHas('tugas', [
            'judul_tugas' => 'Tugas baru',
            'status' => 'terjadwal',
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
            'budidaya_id' => $kegiatan->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Tugas diubah',
            'deskripsi' => 'Deskripsi diubah',
            'prioritas' => 'tinggi',
            'status' => 'selesai',
        ]);

        $response->assertRedirect(route('mandor.tugas.index'));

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
            ->assertDontSee('name="status"');
    }
}
