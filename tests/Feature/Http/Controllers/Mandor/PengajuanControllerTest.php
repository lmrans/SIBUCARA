<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\Membership;
use App\Models\Notifikasi;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengajuanControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('mandor.pengajuan.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_user_who_is_not_mandor(): void
    {
        $user = User::factory()->pekerja()->create();

        $response = $this->actingAs($user)->get(route('mandor.pengajuan.index'));

        $response->assertForbidden();
    }

    public function test_create_form_disables_closed_pertanian_and_excludes_existing_membership(): void
    {
        $mandor = User::factory()->mandor()->create();
        $tersedia = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Tersedia',
            'menerima_mandor' => true,
        ]);
        $ditutup = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Ditutup',
        ]);
        $menunggu = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Menunggu']);

        Membership::factory()->create([
            'pertanian_id' => $menunggu->id,
            'user_id' => $mandor->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.pengajuan.create'));

        $response
            ->assertOk()
            ->assertSee('Kebun Tersedia')
            ->assertSee('Kebun Ditutup')
            ->assertSee('Lowongan Ditutup')
            ->assertSee('disabled', false)
            ->assertDontSee('Kebun Menunggu');
    }

    public function test_index_shows_five_pertanian_then_all_with_open_and_closed_statuses(): void
    {
        $mandor = User::factory()->mandor()->create();
        $tersedia = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Tersedia',
            'menerima_mandor' => true,
        ]);
        $ditutup = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Ditutup']);
        $sudahDiajukan = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Sudah Diajukan']);
        Pertanian::factory()->count(4)->create(['menerima_mandor' => true]);

        Membership::factory()->create([
            'pertanian_id' => $sudahDiajukan->id,
            'user_id' => $mandor->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.pengajuan.index'));

        $response
            ->assertOk()
            ->assertSee('Kebun Tersedia')
            ->assertSee('Kebun Ditutup')
            ->assertSee('Lowongan Ditutup')
            ->assertSee('Lihat Semua Pertanian')
            ->assertSee('Tampilkan Lebih Sedikit')
            ->assertSee('x-model="kataKunci"', false)
            ->assertSee('x-model="filterLowongan"', false)
            ->assertSee('Lowongan tersedia')
            ->assertDontSee('urutan_pelamar')
            ->assertDontSee('Urutan awal')
            ->assertDontSee('Pelamar paling sedikit')
            ->assertSee('x-on:click="tampilkanSemuaPertanian = !tampilkanSemuaPertanian"', false)
            ->assertSee('x-show="tampilkanSemuaPertanian"', false)
            ->assertSee('x-cloak', false)
            ->assertSee('id="semua-pertanian"', false)
            ->assertSee(route('mandor.pengajuan.create', ['pertanian_id' => $tersedia->id]))
            ->assertDontSee(route('mandor.pengajuan.create', ['pertanian_id' => $ditutup->id]))
            ->assertViewHas('pertanians', fn ($pertanians): bool => $pertanians->contains('id', $tersedia->id)
                && $pertanians->contains('id', $ditutup->id)
                && ! $pertanians->contains('id', $sudahDiajukan->id));

        preg_match_all('/<article\b((?:"[^"]*"|\'[^\']*\'|[^>])*)>/', $response->getContent(), $cardAttributes);
        $initiallyVisibleCards = array_filter(
            $cardAttributes[1],
            fn (string $attributes): bool => str_contains($attributes, '|| true)')
        );
        $initiallyHiddenCards = array_filter(
            $cardAttributes[1],
            fn (string $attributes): bool => str_contains($attributes, '|| false)')
        );

        $this->assertCount(6, $cardAttributes[1]);
        $this->assertCount(5, $initiallyVisibleCards);
        $this->assertCount(1, $initiallyHiddenCards);
    }

    public function test_index_shows_an_empty_state_when_no_pertanian_is_available(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create();

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.pengajuan.index'));

        $response
            ->assertOk()
            ->assertSee('Belum ada pertanian lain yang dapat diajukan saat ini.')
            ->assertDontSee('id="semua-pertanian"', false);
    }

    public function test_navigation_shows_only_the_current_mandors_unread_notifications(): void
    {
        $mandor = User::factory()->mandor()->create();
        $notifikasi = Notifikasi::factory()->create([
            'user_id' => $mandor->id,
            'judul' => 'Pengajuan Mandor Disetujui',
            'pesan' => 'Pengajuan ke Kebun Melati telah disetujui.',
            'jenis' => 'pengajuan_mandor_disetujui',
        ]);
        Notifikasi::factory()->create([
            'user_id' => $mandor->id,
            'judul' => 'Notifikasi Sudah Dibaca',
            'status_baca' => 'dibaca',
        ]);
        Notifikasi::factory()->create([
            'judul' => 'Notifikasi Mandor Lain',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.pengajuan.index'));

        $response
            ->assertOk()
            ->assertSee('1 belum dibaca')
            ->assertSee('Pengajuan Mandor Disetujui')
            ->assertSee('Pengajuan ke Kebun Melati telah disetujui.')
            ->assertSee(route('mandor.notifikasi.update', $notifikasi))
            ->assertDontSee('Notifikasi Sudah Dibaca')
            ->assertDontSee('Notifikasi Mandor Lain');
    }

    public function test_index_shows_pending_mandor_applicant_counts_per_pertanian(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanianTerbuka = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Pelamar Banyak',
            'menerima_mandor' => true,
        ]);
        $pertanianTertutup = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Pelamar Sedikit',
            'menerima_mandor' => false,
        ]);
        $pertanianTanpaPelamar = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Tanpa Pelamar',
            'menerima_mandor' => true,
        ]);

        $pelamarMandors = User::factory()->mandor()->count(2)->create();

        foreach ($pelamarMandors as $pelamarMandor) {
            Membership::factory()->create([
                'pertanian_id' => $pertanianTerbuka->id,
                'user_id' => $pelamarMandor->id,
                'status' => 'menunggu',
            ]);
        }

        Membership::factory()->create([
            'pertanian_id' => $pertanianTerbuka->id,
            'user_id' => User::factory()->mandor()->create()->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianTerbuka->id,
            'user_id' => User::factory()->mandor()->create()->id,
            'status' => 'ditolak',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianTerbuka->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'menunggu',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianTertutup->id,
            'user_id' => User::factory()->mandor()->create()->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.pengajuan.index'));

        $response
            ->assertOk()
            ->assertSee('Jumlah pelamar menghitung pengajuan Mandor yang masih menunggu keputusan.')
            ->assertSee('Pelamar Menunggu')
            ->assertSee('2 orang')
            ->assertSee('1 orang')
            ->assertSee('0 orang')
            ->assertViewHas('pertanians', fn ($pertanians): bool => $pertanians->firstWhere('id', $pertanianTerbuka->id)?->pelamar_mandor_menunggu_count === 2
                && $pertanians->firstWhere('id', $pertanianTertutup->id)?->pelamar_mandor_menunggu_count === 1
                && $pertanians->firstWhere('id', $pertanianTanpaPelamar->id)?->pelamar_mandor_menunggu_count === 0
                && $pertanians->pluck('id')->all() === [
                    $pertanianTanpaPelamar->id,
                    $pertanianTerbuka->id,
                    $pertanianTertutup->id,
                ]);
    }

    public function test_create_form_disables_submission_when_no_recruitment_is_open(): void
    {
        $mandor = User::factory()->mandor()->create();
        Pertanian::factory()->create(['menerima_mandor' => false]);

        $response = $this->actingAs($mandor)->get(route('mandor.pengajuan.create'));

        $response
            ->assertOk()
            ->assertSee('Belum ada pertanian yang membuka lowongan Mandor.')
            ->assertSee('disabled="disabled"', false);
    }

    public function test_create_form_preselects_pertanian_from_query_string(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['menerima_mandor' => true]);

        $response = $this->actingAs($mandor)->get(
            route('mandor.pengajuan.create', ['pertanian_id' => $pertanian->id])
        );

        $response
            ->assertOk()
            ->assertSee('value="'.$pertanian->id.'" selected', false);
    }

    public function test_rejects_empty_payload(): void
    {
        $mandor = User::factory()->mandor()->create();

        $response = $this->actingAs($mandor)->post(route('mandor.pengajuan.store'), []);

        $response->assertSessionHasErrors([
            'pertanian_id',
            'no_hp',
            'riwayat_pendidikan',
            'alamat',
        ]);
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_rejects_pertanian_that_is_not_available(): void
    {
        $mandor = User::factory()->mandor()->create();

        $response = $this->actingAs($mandor)->post(
            route('mandor.pengajuan.store'),
            $this->validPayload(999999)
        );

        $response->assertSessionHasErrors('pertanian_id');
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_rejects_a_direct_application_to_a_closed_pertanian(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['menerima_mandor' => false]);

        $response = $this->actingAs($mandor)->post(
            route('mandor.pengajuan.store'),
            $this->validPayload($pertanian->id)
        );

        $response->assertSessionHasErrors([
            'pertanian_id' => 'Pertanian ini sedang tidak membuka rekrutmen Mandor.',
        ]);
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_stores_pengajuan_with_valid_data_and_files(): void
    {
        Storage::fake('public');

        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['menerima_mandor' => true]);

        $response = $this->actingAs($mandor)->post(route('mandor.pengajuan.store'), [
            ...$this->validPayload($pertanian->id),
            'foto' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('mandor.pengajuan.index'));

        $this->assertDatabaseHas('memberships', [
            'user_id' => $mandor->id,
            'pertanian_id' => $pertanian->id,
            'status' => 'menunggu',
            'no_hp' => '081234567890',
            'riwayat_pendidikan' => 'SMA Negeri 1 Mamuju',
            'pengalaman_kerja' => 'Mengelola kebun kakao selama 3 tahun.',
            'alamat' => 'Jl. Poros Mamuju No. 10',
        ]);

        $pengajuan = Membership::where('user_id', $mandor->id)->firstOrFail();

        $this->assertNotNull($pengajuan->foto);
        $this->assertNotNull($pengajuan->cv);
        Storage::disk('public')->assertExists($pengajuan->foto);
        Storage::disk('public')->assertExists($pengajuan->cv);
    }

    public function test_rejects_invalid_uploaded_files(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['menerima_mandor' => true]);

        $response = $this->actingAs($mandor)->post(route('mandor.pengajuan.store'), [
            ...$this->validPayload($pertanian->id),
            'foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'cv' => UploadedFile::fake()->create('gambar.png', 100, 'image/png'),
        ]);

        $response->assertSessionHasErrors(['foto', 'cv']);
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_rejects_duplicate_active_pengajuan(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['menerima_mandor' => true]);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->post(
            route('mandor.pengajuan.store'),
            $this->validPayload($pertanian->id)
        );

        $response->assertStatus(409);
        $this->assertDatabaseCount('memberships', 1);
    }

    public function test_can_reapply_to_a_new_farm_after_the_contract_is_terminated(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanianLama = Pertanian::factory()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLama->id,
            'user_id' => $mandor->id,
            'status' => 'diputus',
        ]);
        $pertanianBaru = Pertanian::factory()->create(['menerima_mandor' => true]);

        $response = $this->actingAs($mandor)->post(
            route('mandor.pengajuan.store'),
            $this->validPayload($pertanianBaru->id)
        );

        $response->assertRedirect(route('mandor.pengajuan.index'));
        $this->assertDatabaseHas('memberships', [
            'user_id' => $mandor->id,
            'pertanian_id' => $pertanianBaru->id,
            'status' => 'menunggu',
        ]);
        $this->assertModelExists($mandor);
    }

    /**
     * @return array<string, string|int>
     */
    private function validPayload(int $pertanianId): array
    {
        return [
            'pertanian_id' => $pertanianId,
            'no_hp' => '081234567890',
            'riwayat_pendidikan' => 'SMA Negeri 1 Mamuju',
            'pengalaman_kerja' => 'Mengelola kebun kakao selama 3 tahun.',
            'alamat' => 'Jl. Poros Mamuju No. 10',
        ];
    }
}
