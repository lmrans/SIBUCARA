<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LowonganPekerjaControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Pertanian}
     */
    private function mandorDenganPertanianAktif(): array
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Kakao']);

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        return [$mandor, $pertanian];
    }

    /**
     * @return array<string, mixed>
     */
    private function dataPengaturan(Pertanian $pertanian, array $overrides = []): array
    {
        return [
            'settings' => [
                $pertanian->id => array_merge([
                    'menerima_pekerja' => 1,
                    'kuota_pekerja' => 5,
                    'usia_pekerja_min' => 18,
                    'usia_pekerja_max' => 60,
                ], $overrides),
            ],
        ];
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('mandor.lowongan-pekerja.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_user_who_is_not_mandor(): void
    {
        $user = User::factory()->pekerja()->create();

        $response = $this->actingAs($user)->get(route('mandor.lowongan-pekerja.index'));

        $response->assertForbidden();
    }

    public function test_lists_only_pertanians_managed_by_the_mandor(): void
    {
        [$mandor, $pertanianAktif] = $this->mandorDenganPertanianAktif();
        $pertanianLain = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Orang Lain']);
        Membership::factory()->create([
            'pertanian_id' => $pertanianAktif->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => User::factory()->mandor()->create()->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.lowongan-pekerja.index'));

        $response
            ->assertOk()
            ->assertSee('Kebun Kakao')
            ->assertSee('1 pekerja aktif')
            ->assertDontSee('Kebun Orang Lain');
    }

    public function test_updates_worker_recruitment_settings_for_managed_pertanian(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();

        $response = $this->actingAs($mandor)->put(
            route('mandor.lowongan-pekerja.update', $pertanian),
            $this->dataPengaturan($pertanian, [
                'menerima_pekerja' => 0,
                'kuota_pekerja' => 8,
                'usia_pekerja_min' => 20,
                'usia_pekerja_max' => 45,
            ])
        );

        $response->assertRedirect(route('mandor.lowongan-pekerja.index'));
        $this->assertDatabaseHas('pertanians', [
            'id' => $pertanian->id,
            'menerima_pekerja' => false,
            'kuota_pekerja' => 8,
            'usia_pekerja_min' => 20,
            'usia_pekerja_max' => 45,
        ]);
    }

    public function test_rejects_quota_below_existing_active_worker_count(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($mandor)->put(
            route('mandor.lowongan-pekerja.update', $pertanian),
            $this->dataPengaturan($pertanian, ['kuota_pekerja' => 0])
        );

        $response->assertSessionHasErrors([
            'settings.'.$pertanian->id.'.kuota_pekerja' => 'Kuota tidak boleh kurang dari jumlah pekerja aktif (1).',
        ]);
        $this->assertDatabaseHas('pertanians', [
            'id' => $pertanian->id,
            'kuota_pekerja' => null,
        ]);
    }

    public function test_rejects_an_invalid_worker_age_range(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();

        $response = $this->actingAs($mandor)->put(
            route('mandor.lowongan-pekerja.update', $pertanian),
            $this->dataPengaturan($pertanian, [
                'usia_pekerja_min' => 40,
                'usia_pekerja_max' => 30,
            ])
        );

        $response->assertSessionHasErrors('settings.'.$pertanian->id.'.usia_pekerja_max');
        $this->assertDatabaseHas('pertanians', [
            'id' => $pertanian->id,
            'usia_pekerja_min' => 18,
            'usia_pekerja_max' => 100,
        ]);
    }

    public function test_returns_not_found_when_mandor_updates_an_unassigned_pertanian(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create();

        $response = $this->actingAs($mandor)->put(
            route('mandor.lowongan-pekerja.update', $pertanian),
            $this->dataPengaturan($pertanian)
        );

        $response->assertNotFound();
        $this->assertDatabaseHas('pertanians', [
            'id' => $pertanian->id,
            'menerima_pekerja' => false,
        ]);
    }
}
