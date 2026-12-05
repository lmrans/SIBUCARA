<?php

namespace Tests\Feature\Http\Controllers\Pekerja;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengajuanControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function dataPengajuan(Pertanian $pertanian, array $overrides = []): array
    {
        return array_merge([
            'pertanian_id' => $pertanian->id,
            'gender' => 'perempuan',
            'usia' => 25,
            'no_hp' => '081234567890',
            'pengalaman_kerja' => 'Pernah membantu panen.',
            'alamat' => 'Majene, Sulawesi Barat',
        ], $overrides);
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('pekerja.pengajuan.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_user_who_is_not_pekerja(): void
    {
        $user = User::factory()->mandor()->create();

        $response = $this->actingAs($user)->get(route('pekerja.pengajuan.index'));

        $response->assertForbidden();
    }

    public function test_lists_only_own_pengajuan(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanianSaya = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Saya']);
        Membership::factory()->create([
            'pertanian_id' => $pertanianSaya->id,
            'user_id' => $pekerja->id,
            'status' => 'menunggu',
        ]);

        $pertanianLain = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Orang Lain']);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.pengajuan.index'));

        $response
            ->assertOk()
            ->assertSee('Kebun Saya')
            ->assertDontSee('Kebun Orang Lain');
    }

    public function test_create_form_only_offers_available_pertanian(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $tersedia = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Tersedia',
            'menerima_pekerja' => true,
        ]);
        $menunggu = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Menunggu']);

        Membership::factory()->create([
            'pertanian_id' => $menunggu->id,
            'user_id' => $pekerja->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.pengajuan.create'));

        $response
            ->assertOk()
            ->assertSee('Kebun Tersedia')
            ->assertSee('name="gender"', false)
            ->assertSee('name="usia"', false)
            ->assertSee('name="no_hp"', false)
            ->assertSee('name="alamat"', false)
            ->assertSee('name="pengalaman_kerja"', false)
            ->assertSee('name="foto"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertDontSee('Kebun Menunggu');
    }

    public function test_create_form_preselects_requested_available_pertanian(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['menerima_pekerja' => true]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.pengajuan.create', [
            'pertanian_id' => $pertanian->id,
        ]));

        $response
            ->assertOk()
            ->assertViewHas('pertanianTerpilih', $pertanian->id)
            ->assertSee('value="'.$pertanian->id.'" selected', false);
    }

    public function test_rejects_empty_payload(): void
    {
        $pekerja = User::factory()->pekerja()->create();

        $response = $this->actingAs($pekerja)->post(route('pekerja.pengajuan.store'), []);

        $response->assertSessionHasErrors('pertanian_id');
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_rejects_pertanian_that_is_not_available(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['menerima_pekerja' => true]);

        $response = $this->actingAs($pekerja)->post(route('pekerja.pengajuan.store'), [
            'pertanian_id' => 999999,
        ]);

        $response->assertSessionHasErrors('pertanian_id');
        $this->assertDatabaseCount('memberships', 0);

        $pertanian->delete();
    }

    public function test_stores_pengajuan_with_valid_data(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['menerima_pekerja' => true]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian)
        );

        $response->assertRedirect(route('pekerja.pengajuan.index'));

        $this->assertDatabaseHas('memberships', [
            'user_id' => $pekerja->id,
            'pertanian_id' => $pertanian->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_notifies_active_mandors_when_a_worker_applies(): void
    {
        $pekerja = User::factory()->pekerja()->create(['name' => 'Calon Pekerja']);
        $pertanian = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Kakao',
            'menerima_pekerja' => true,
        ]);
        $mandorAktif = User::factory()->mandor()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandorAktif->id,
            'status' => 'disetujui',
        ]);

        $mandorMenunggu = User::factory()->mandor()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandorMenunggu->id,
            'status' => 'menunggu',
        ]);

        $pertanianLain = Pertanian::factory()->create();
        $mandorPertanianLain = User::factory()->mandor()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $mandorPertanianLain->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian)
        );

        $response->assertRedirect(route('pekerja.pengajuan.index'));
        $this->assertDatabaseCount('notifikasis', 1);
        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $mandorAktif->id,
            'judul' => 'Pengajuan Pekerja Baru',
            'pesan' => 'Calon Pekerja mengajukan bergabung ke pertanian Kebun Kakao.',
            'jenis' => 'pengajuan_pekerja_baru',
            'status_baca' => 'belum_dibaca',
        ]);
    }

    public function test_rejects_duplicate_active_pengajuan(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['menerima_pekerja' => true]);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian)
        );

        $response->assertStatus(409);
        $this->assertDatabaseCount('memberships', 1);
    }

    public function test_can_reapply_to_a_new_farm_after_the_contract_is_terminated(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanianLama = Pertanian::factory()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLama->id,
            'user_id' => $pekerja->id,
            'status' => 'diputus',
        ]);
        $pertanianBaru = Pertanian::factory()->create(['menerima_pekerja' => true]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanianBaru)
        );

        $response->assertRedirect(route('pekerja.pengajuan.index'));
        $this->assertDatabaseHas('memberships', [
            'user_id' => $pekerja->id,
            'pertanian_id' => $pertanianBaru->id,
            'status' => 'menunggu',
        ]);
        $this->assertModelExists($pekerja);
    }

    public function test_rejects_application_for_age_outside_the_farms_configured_range(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create([
            'menerima_pekerja' => true,
            'usia_pekerja_min' => 21,
            'usia_pekerja_max' => 35,
        ]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian, ['usia' => 20])
        );

        $response->assertSessionHasErrors([
            'usia' => 'Usia Anda di bawah rentang yang diterima pertanian ini.',
        ]);
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_rejects_application_when_worker_age_exceeds_the_farms_range(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create([
            'menerima_pekerja' => true,
            'usia_pekerja_min' => 21,
            'usia_pekerja_max' => 35,
        ]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian, ['usia' => 36])
        );

        $response->assertSessionHasErrors([
            'usia' => 'Usia Anda melebihi rentang yang diterima pertanian ini.',
        ]);
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_rejects_application_when_required_profile_fields_are_missing(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['menerima_pekerja' => true]);

        $response = $this->actingAs($pekerja)->post(route('pekerja.pengajuan.store'), [
            'pertanian_id' => $pertanian->id,
        ]);

        $response->assertSessionHasErrors(['gender', 'usia', 'no_hp', 'alamat', 'pengalaman_kerja']);
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_stores_optional_photo_and_worker_profile_details(): void
    {
        Storage::fake('public');
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['menerima_pekerja' => true]);
        $foto = UploadedFile::fake()->image('pas-foto.jpg');

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian, [
                'gender' => 'laki_laki',
                'usia' => 30,
                'no_hp' => '081111222233',
                'alamat' => 'Jalan Kebun No. 1',
                'pengalaman_kerja' => 'Pernah bekerja di kebun.',
                'foto' => $foto,
            ])
        );

        $response->assertRedirect(route('pekerja.pengajuan.index'));
        $pengajuan = Membership::query()->where('user_id', $pekerja->id)->firstOrFail();
        $this->assertSame('laki_laki', $pengajuan->gender);
        $this->assertSame(30, $pengajuan->usia);
        $this->assertSame('081111222233', $pengajuan->no_hp);
        $this->assertSame('Jalan Kebun No. 1', $pengajuan->alamat);
        $this->assertSame('Pernah bekerja di kebun.', $pengajuan->pengalaman_kerja);
        Storage::disk('public')->assertExists($pengajuan->foto);
    }

    public function test_rejects_application_when_worker_quota_is_full(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create([
            'menerima_pekerja' => true,
            'kuota_pekerja' => 1,
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian)
        );

        $response->assertSessionHasErrors([
            'pertanian_id' => 'Kuota pekerja pertanian ini sudah penuh.',
        ]);
        $this->assertDatabaseCount('memberships', 1);
    }

    public function test_rejects_non_image_worker_photo_uploads(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create(['menerima_pekerja' => true]);

        $response = $this->actingAs($pekerja)->post(
            route('pekerja.pengajuan.store'),
            $this->dataPengajuan($pertanian, [
                'foto' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf'),
            ])
        );

        $response->assertSessionHasErrors('foto');
        $this->assertDatabaseCount('memberships', 0);
    }
}
