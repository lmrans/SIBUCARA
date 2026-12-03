<?php

namespace Tests\Feature\Http\Controllers\Pemilik;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class KeanggotaanControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array<int, string>>
     */
    public static function unprivilegedRoles(): array
    {
        return [
            'mandor' => ['mandor'],
            'pekerja' => ['pekerja'],
        ];
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function nonActiveStatuses(): array
    {
        return [
            'menunggu' => ['menunggu'],
            'ditolak' => ['ditolak'],
            'diputus' => ['diputus'],
        ];
    }

    public function test_redirects_guests_to_login(): void
    {
        $keanggotaan = Membership::factory()->create(['status' => 'disetujui']);

        $response = $this->delete(route('pemilik.keanggotaan.destroy', $keanggotaan));

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('unprivilegedRoles')]
    public function test_returns_403_for_unprivileged_roles(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);
        $keanggotaan = Membership::factory()->create(['status' => 'disetujui']);

        $response = $this->actingAs($user)->delete(route('pemilik.keanggotaan.destroy', $keanggotaan));

        $response->assertForbidden();
    }

    public function test_returns_404_for_a_membership_owned_by_another_owner(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianLain = Pertanian::factory()->create();
        $keanggotaan = Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pemilik)->delete(route('pemilik.keanggotaan.destroy', $keanggotaan));

        $response->assertNotFound();
        $this->assertDatabaseHas('memberships', [
            'id' => $keanggotaan->id,
            'status' => 'disetujui',
        ]);
    }

    #[DataProvider('nonActiveStatuses')]
    public function test_rejects_terminating_a_membership_that_is_not_active(string $status): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $keanggotaan = Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'status' => $status,
        ]);

        $response = $this->actingAs($pemilik)->delete(route('pemilik.keanggotaan.destroy', $keanggotaan));

        $response->assertConflict();
        $this->assertDatabaseHas('memberships', [
            'id' => $keanggotaan->id,
            'status' => $status,
        ]);
    }

    public function test_terminates_an_active_membership_without_deleting_the_account(): void
    {
        $this->travelTo('2026-12-03 10:00:00');

        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $pekerja = User::factory()->pekerja()->create();
        $keanggotaan = Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pemilik)->delete(route('pemilik.keanggotaan.destroy', $keanggotaan));

        $response
            ->assertRedirect(route('pemilik.pengguna.index'))
            ->assertSessionHas('success', 'Kontrak keanggotaan berhasil diputus. Akun pengguna tetap aktif.');
        $this->assertDatabaseHas('memberships', [
            'id' => $keanggotaan->id,
            'status' => 'diputus',
            'divalidasi_oleh' => $pemilik->id,
        ]);
        $this->assertSame('2026-12-03', $keanggotaan->fresh()->tanggal_verifikasi->toDateString());
        $this->assertModelExists($pekerja);
    }
}
