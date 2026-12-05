<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerifikasiPekerjaControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: User, 2: Pertanian, 3: Membership}
     */
    private function mandorDanPengajuanPekerja(): array
    {
        $mandor = User::factory()->mandor()->create();
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Kakao']);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        $pengajuan = Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'menunggu',
        ]);

        return [$mandor, $pekerja, $pertanian, $pengajuan];
    }

    public function test_approving_a_worker_application_notifies_the_worker(): void
    {
        [$mandor, $pekerja, $pertanian, $pengajuan] = $this->mandorDanPengajuanPekerja();

        $response = $this->actingAs($mandor)->put(
            route('mandor.verifikasi-pekerja.update', $pengajuan),
            ['status' => 'disetujui']
        );

        $response->assertRedirect(route('mandor.verifikasi-pekerja.index'));
        $this->assertDatabaseHas('memberships', [
            'id' => $pengajuan->id,
            'status' => 'disetujui',
            'divalidasi_oleh' => $mandor->id,
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $pekerja->id,
            'judul' => 'Lamaran Pekerja Disetujui',
            'pesan' => 'Lamaran Anda untuk bergabung ke pertanian Kebun Kakao telah disetujui.',
            'jenis' => 'pengajuan_pekerja_disetujui',
            'status_baca' => 'belum_dibaca',
        ]);
    }

    public function test_rejecting_a_worker_application_notifies_the_worker(): void
    {
        [$mandor, $pekerja, , $pengajuan] = $this->mandorDanPengajuanPekerja();

        $response = $this->actingAs($mandor)->put(
            route('mandor.verifikasi-pekerja.update', $pengajuan),
            ['status' => 'ditolak']
        );

        $response->assertRedirect(route('mandor.verifikasi-pekerja.index'));
        $this->assertDatabaseHas('memberships', [
            'id' => $pengajuan->id,
            'status' => 'ditolak',
            'divalidasi_oleh' => $mandor->id,
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $pekerja->id,
            'judul' => 'Lamaran Pekerja Ditolak',
            'jenis' => 'pengajuan_pekerja_ditolak',
            'status_baca' => 'belum_dibaca',
        ]);
    }

    public function test_show_displays_worker_profile_fields_and_escapes_free_text(): void
    {
        [$mandor, , , $pengajuan] = $this->mandorDanPengajuanPekerja();
        $pengajuan->update([
            'gender' => 'laki_laki',
            'usia' => 28,
            'no_hp' => '081234567890',
            'alamat' => '<script>alert("alamat")</script>',
            'pengalaman_kerja' => '<script>alert("pengalaman")</script>',
        ]);

        $response = $this->actingAs($mandor)->get(
            route('mandor.verifikasi-pekerja.show', $pengajuan)
        );

        $response
            ->assertOk()
            ->assertSee('Laki-laki')
            ->assertSee('28 tahun')
            ->assertSee('081234567890')
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);
    }

    public function test_cannot_approve_worker_application_when_quota_is_full(): void
    {
        [$mandor, , $pertanian, $pengajuan] = $this->mandorDanPengajuanPekerja();
        $pertanian->update(['kuota_pekerja' => 1]);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->put(
            route('mandor.verifikasi-pekerja.update', $pengajuan),
            ['status' => 'disetujui']
        );

        $response->assertSessionHasErrors([
            'status' => 'Kuota pekerja pertanian ini sudah penuh.',
        ]);
        $this->assertDatabaseHas('memberships', [
            'id' => $pengajuan->id,
            'status' => 'menunggu',
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_mandor_cannot_verify_a_worker_application_for_an_unassigned_farm(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pengajuan = Membership::factory()->create([
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($mandor)->put(
            route('mandor.verifikasi-pekerja.update', $pengajuan),
            ['status' => 'disetujui']
        );

        $response->assertNotFound();
        $this->assertDatabaseHas('memberships', [
            'id' => $pengajuan->id,
            'status' => 'menunggu',
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }
}
