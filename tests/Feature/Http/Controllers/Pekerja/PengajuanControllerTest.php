<?php

namespace Tests\Feature\Http\Controllers\Pekerja;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengajuanControllerTest extends TestCase
{
    use RefreshDatabase;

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
        $tersedia = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Tersedia']);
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
            ->assertDontSee('Kebun Menunggu');
    }

    public function test_create_form_preselects_requested_available_pertanian(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create();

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
        $pertanian = Pertanian::factory()->create();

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
        $pertanian = Pertanian::factory()->create();

        $response = $this->actingAs($pekerja)->post(route('pekerja.pengajuan.store'), [
            'pertanian_id' => $pertanian->id,
        ]);

        $response->assertRedirect(route('pekerja.pengajuan.index'));

        $this->assertDatabaseHas('memberships', [
            'user_id' => $pekerja->id,
            'pertanian_id' => $pertanian->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_rejects_duplicate_active_pengajuan(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $pertanian = Pertanian::factory()->create();
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $pekerja->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($pekerja)->post(route('pekerja.pengajuan.store'), [
            'pertanian_id' => $pertanian->id,
        ]);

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
        $pertanianBaru = Pertanian::factory()->create();

        $response = $this->actingAs($pekerja)->post(route('pekerja.pengajuan.store'), [
            'pertanian_id' => $pertanianBaru->id,
        ]);

        $response->assertRedirect(route('pekerja.pengajuan.index'));
        $this->assertDatabaseHas('memberships', [
            'user_id' => $pekerja->id,
            'pertanian_id' => $pertanianBaru->id,
            'status' => 'menunggu',
        ]);
        $this->assertModelExists($pekerja);
    }
}
