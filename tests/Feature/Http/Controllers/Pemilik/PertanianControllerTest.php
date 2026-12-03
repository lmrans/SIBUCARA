<?php

namespace Tests\Feature\Http\Controllers\Pemilik;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PertanianControllerTest extends TestCase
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

    public function test_lists_only_the_owners_farms_and_their_summary(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Milik Sendiri',
            'luas_lahan' => 3.25,
            'satuan_luas' => 'dekameter_persegi',
        ]);
        Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Pemilik Lain',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pertanian.index'));

        $response
            ->assertOk()
            ->assertSee('Kebun Milik Sendiri')
            ->assertDontSee('Kebun Pemilik Lain')
            ->assertSee('3,25 dam²')
            ->assertSee('1');
    }

    public function test_redirects_guests_to_login(): void
    {
        $response = $this->get(route('pemilik.pertanian.index'));

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('unprivilegedRoles')]
    public function test_returns_403_for_unprivileged_roles(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route('pemilik.pertanian.index'));

        $response->assertForbidden();
    }

    public function test_creates_a_farm_owned_by_the_authenticated_pemilik(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $response = $this->actingAs($pemilik)->post(route('pemilik.pertanian.store'), [
            'nama_pertanian' => 'Kebun Baru',
            'lokasi' => 'Bandung',
            'luas_lahan' => 12.5,
            'satuan_luas' => 'meter_persegi',
            'deskripsi' => 'Lahan cabai rawit',
        ]);

        $response->assertRedirect(route('pemilik.pertanian.index'));
        $this->assertDatabaseHas('pertanians', [
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Baru',
            'lokasi' => 'Bandung',
            'satuan_luas' => 'meter_persegi',
        ]);
    }

    public function test_rejects_an_empty_luas_lahan(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $response = $this->actingAs($pemilik)->post(route('pemilik.pertanian.store'), [
            'nama_pertanian' => 'Kebun Tanpa Luas',
            'lokasi' => 'Bandung',
            'luas_lahan' => '',
            'satuan_luas' => 'hektar',
            'deskripsi' => null,
        ]);

        $response->assertSessionHasErrors('luas_lahan');
        $this->assertDatabaseMissing('pertanians', ['nama_pertanian' => 'Kebun Tanpa Luas']);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function invalidSatuanLuas(): array
    {
        return [
            'tidak didukung' => ['acre'],
            'kosong' => [''],
        ];
    }

    #[DataProvider('invalidSatuanLuas')]
    public function test_rejects_an_invalid_satuan_luas(string $satuanLuas): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $response = $this->actingAs($pemilik)->post(route('pemilik.pertanian.store'), [
            'nama_pertanian' => 'Kebun Satuan Salah',
            'lokasi' => 'Bandung',
            'luas_lahan' => 1,
            'satuan_luas' => $satuanLuas,
            'deskripsi' => null,
        ]);

        $response->assertSessionHasErrors('satuan_luas');
        $this->assertDatabaseMissing('pertanians', ['nama_pertanian' => 'Kebun Satuan Salah']);
    }

    public function test_create_form_offers_every_supported_land_unit(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $response = $this->actingAs($pemilik)->get(route('pemilik.pertanian.create'));

        $response
            ->assertOk()
            ->assertSee('Hektar (ha)')
            ->assertSee('Meter persegi (m²)')
            ->assertSee('Dekameter persegi (dam²)');
    }

    public function test_edit_form_preselects_the_stored_land_unit(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'satuan_luas' => 'dekameter_persegi',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pertanian.edit', $pertanian));

        $response
            ->assertOk()
            ->assertSee('value="dekameter_persegi" selected', false);
    }

    public function test_updates_an_owned_farm_and_persists_the_change(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);

        $response = $this->actingAs($pemilik)->put(route('pemilik.pertanian.update', $pertanian), [
            'nama_pertanian' => 'Kebun Diperbarui',
            'lokasi' => 'Garut',
            'luas_lahan' => 20,
            'satuan_luas' => 'dekameter_persegi',
            'deskripsi' => 'Deskripsi baru',
        ]);

        $response->assertRedirect(route('pemilik.pertanian.index'));
        $this->assertDatabaseHas('pertanians', [
            'id' => $pertanian->id,
            'nama_pertanian' => 'Kebun Diperbarui',
            'lokasi' => 'Garut',
            'satuan_luas' => 'dekameter_persegi',
        ]);
    }

    public function test_shows_the_selected_land_unit_with_equivalent_units(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Satuan',
            'luas_lahan' => 2.5,
            'satuan_luas' => 'hektar',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pertanian.show', $pertanian));

        $response
            ->assertOk()
            ->assertSee('2,50 ha')
            ->assertSee('25.000,00 m²')
            ->assertSee('250,00 dam²');
    }

    public function test_summarises_total_land_area_across_different_units(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'luas_lahan' => 1.5,
            'satuan_luas' => 'hektar',
        ]);
        Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'luas_lahan' => 5000,
            'satuan_luas' => 'meter_persegi',
        ]);
        Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'luas_lahan' => 10,
            'satuan_luas' => 'dekameter_persegi',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pertanian.index'));

        $response
            ->assertOk()
            ->assertSee('2,10 ha')
            ->assertSee('21.000 m²');
    }

    public function test_returns_404_for_a_farm_owned_by_another_pemilik(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianLain = Pertanian::factory()->create();

        $response = $this->actingAs($pemilik)->get(route('pemilik.pertanian.show', $pertanianLain));

        $response->assertNotFound();
    }

    public function test_deletes_an_empty_owned_farm(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);

        $response = $this->actingAs($pemilik)->delete(route('pemilik.pertanian.destroy', $pertanian));

        $response->assertRedirect(route('pemilik.pertanian.index'));
        $this->assertDatabaseMissing('pertanians', ['id' => $pertanian->id]);
    }

    public function test_blocks_deleting_a_farm_that_still_has_related_data(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        Membership::factory()->create(['pertanian_id' => $pertanian->id]);
        Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);

        $response = $this->actingAs($pemilik)->delete(route('pemilik.pertanian.destroy', $pertanian));

        $response
            ->assertRedirect(route('pemilik.pertanian.index'))
            ->assertSessionHas('error', fn (string $message): bool => str_contains($message, 'anggota')
                && str_contains($message, 'tanaman'));
        $this->assertDatabaseHas('pertanians', ['id' => $pertanian->id]);
    }

    public function test_returns_404_when_deleting_a_farm_owned_by_another_pemilik(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianLain = Pertanian::factory()->create();

        $response = $this->actingAs($pemilik)->delete(route('pemilik.pertanian.destroy', $pertanianLain));

        $response->assertNotFound();
        $this->assertDatabaseHas('pertanians', ['id' => $pertanianLain->id]);
    }
}
