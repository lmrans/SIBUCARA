<?php

namespace Tests\Feature\Http\Controllers\Pemilik;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PenggunaControllerTest extends TestCase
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

    public function test_lists_only_the_owners_account_and_farm_members(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $mandor = User::factory()->mandor()->create(['name' => 'Mandor Bersama']);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        $orangLain = User::factory()->pekerja()->create(['name' => 'Pekerja Asing']);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pengguna.index'));

        $response
            ->assertOk()
            ->assertSee('Mandor Bersama')
            ->assertSee($pertanian->nama_pertanian)
            ->assertDontSee('Pekerja Asing');
    }

    public function test_excludes_pending_members_from_owner_list_while_showing_the_application_notification(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $calonMandor = User::factory()->mandor()->create(['name' => 'Calon Mandor Menunggu']);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $calonMandor->id,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pengguna.index'));

        $response
            ->assertOk()
            ->assertSee('Calon Mandor Menunggu')
            ->assertViewHas(
                'penggunas',
                fn ($penggunas): bool => ! $penggunas->getCollection()->contains('id', $calonMandor->id)
            );
    }

    public function test_redirects_guests_to_login(): void
    {
        $response = $this->get(route('pemilik.pengguna.index'));

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('unprivilegedRoles')]
    public function test_returns_403_for_unprivileged_roles(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route('pemilik.pengguna.index'));

        $response->assertForbidden();
    }

    public function test_shows_member_detail_without_account_management_actions(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $mandor = User::factory()->mandor()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pengguna.show', $mandor));

        $response
            ->assertOk()
            ->assertSee($pertanian->nama_pertanian)
            ->assertSee('Disetujui')
            ->assertSee('Putus Kontrak')
            ->assertDontSee('Edit')
            ->assertDontSee('Hapus');
    }

    public function test_does_not_expose_edit_or_delete_actions_on_the_member_list(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $pekerja = User::factory()->pekerja()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pengguna.index'));

        $response
            ->assertOk()
            ->assertSee('Putus Kontrak')
            ->assertDontSee('Edit')
            ->assertDontSee('Hapus');
    }

    public function test_account_edit_and_delete_endpoints_are_not_available(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $mandor = User::factory()->mandor()->create(['name' => 'Mandor Tetap']);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $this->actingAs($pemilik)
            ->get('/pemilik/pengguna/'.$mandor->id.'/edit')
            ->assertNotFound();

        $this->actingAs($pemilik)
            ->put('/pemilik/pengguna/'.$mandor->id, ['name' => 'Nama Diubah'])
            ->assertMethodNotAllowed();

        $this->actingAs($pemilik)
            ->delete('/pemilik/pengguna/'.$mandor->id)
            ->assertMethodNotAllowed();

        $this->assertDatabaseHas('users', [
            'id' => $mandor->id,
            'name' => 'Mandor Tetap',
        ]);
    }

    public function test_returns_404_for_a_user_outside_the_owners_farms(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pemilikLain = User::factory()->pemilik()->create();
        $pertanianLain = Pertanian::factory()->create(['pemilik_id' => $pemilikLain->id]);
        $pekerja = User::factory()->pekerja()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.pengguna.show', $pekerja));

        $response->assertNotFound();
    }
}
