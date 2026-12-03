<?php

namespace Tests\Feature\Http\Controllers\Mandor;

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

    public function test_create_form_only_offers_available_pertanian(): void
    {
        $mandor = User::factory()->mandor()->create();
        $tersedia = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Tersedia']);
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
            ->assertDontSee('Kebun Menunggu');
    }

    public function test_index_lists_available_pertanian_in_the_recruitment_section(): void
    {
        $mandor = User::factory()->mandor()->create();
        $tersedia = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Tersedia']);
        $sudahDiajukan = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Sudah Diajukan']);

        Membership::factory()->create([
            'pertanian_id' => $sudahDiajukan->id,
            'user_id' => $mandor->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.pengajuan.index'));

        $response
            ->assertOk()
            ->assertSee('Kebun Tersedia')
            ->assertSee('Lihat Selengkapnya')
            ->assertSee('id="semua-pertanian"', false)
            ->assertSee(route('mandor.pengajuan.create', ['pertanian_id' => $tersedia->id]))
            ->assertViewHas('pertanianTersedia', fn ($pertanianTersedia): bool => $pertanianTersedia->contains('id', $tersedia->id)
                && ! $pertanianTersedia->contains('id', $sudahDiajukan->id));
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
            ->assertSee('Belum ada pertanian yang membuka rekrutmen mandor saat ini.')
            ->assertDontSee('id="semua-pertanian"', false);
    }

    public function test_create_form_preselects_pertanian_from_query_string(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create();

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

    public function test_stores_pengajuan_with_valid_data_and_files(): void
    {
        Storage::fake('public');

        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create();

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
        $pertanian = Pertanian::factory()->create();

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
        $pertanian = Pertanian::factory()->create();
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
        $pertanianBaru = Pertanian::factory()->create();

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
