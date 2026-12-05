<?php

namespace Tests\Feature\Http\Controllers\Pemilik;

use App\Models\KegiatanBudidaya;
use App\Models\Lahan;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BudidayaControllerTest extends TestCase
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

    public function test_lists_only_cultivation_activities_from_the_owned_farms(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        KegiatanBudidaya::factory()->create([
            'tanaman_id' => $tanaman->id,
            'nama_kegiatan' => 'Kegiatan Milik Sendiri',
        ]);
        KegiatanBudidaya::factory()->create(['nama_kegiatan' => 'Kegiatan Pemilik Lain']);

        $response = $this->actingAs($pemilik)->get(route('pemilik.budidaya.index'));

        $response
            ->assertOk()
            ->assertSee('Kegiatan Milik Sendiri')
            ->assertDontSee('Kegiatan Pemilik Lain');
    }

    public function test_displays_filtered_crop_monitoring_data_only_from_owned_farms(): void
    {
        Storage::fake('public');

        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Kakao',
        ]);
        $pertanianLain = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Sayur',
        ]);
        $pertanianAsing = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Asing']);
        $lahan = Lahan::create([
            'pertanian_id' => $pertanian->id,
            'kode_lahan' => 'C-03',
        ]);
        $foto = 'tanaman/kakao.jpg';
        Storage::disk('public')->put($foto, 'foto kakao');

        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'lahan_id' => $lahan->id,
            'nama_tanaman' => 'Kakao Sulawesi',
            'jenis' => 'Kakao',
            'tanggal_tanam' => '2026-11-20',
            'foto' => $foto,
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Buah berkembang dengan baik.',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Tidak Cocok',
            'status' => 'nonaktif',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'nama_tanaman' => 'Sawi Kebun Lain',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanianAsing->id,
            'nama_tanaman' => 'Kakao Milik Orang Lain',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.budidaya.index', [
            'pertanian_id' => $pertanian->id,
            'search' => 'Kakao',
            'status' => 'aktif',
        ]));

        $response
            ->assertOk()
            ->assertSee('Kakao Sulawesi')
            ->assertSee('C-03')
            ->assertSee('Berbuah')
            ->assertSee('Buah berkembang dengan baik.')
            ->assertSee(Storage::disk('public')->url($foto), false)
            ->assertSee(route('pemilik.tanaman.show', $tanaman), false)
            ->assertDontSee('Cabai Tidak Cocok')
            ->assertDontSee('Sawi Kebun Lain')
            ->assertDontSee('Kakao Milik Orang Lain')
            ->assertViewHas('ringkasan', ['total' => 2, 'aktif' => 1]);
    }

    public function test_redirects_guests_to_login(): void
    {
        $response = $this->get(route('pemilik.budidaya.index'));

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('unprivilegedRoles')]
    public function test_returns_403_for_unprivileged_roles(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route('pemilik.budidaya.index'));

        $response->assertForbidden();
    }

    public function test_creates_an_activity_for_a_plant_in_an_owned_farm(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);

        $response = $this->actingAs($pemilik)->post(route('pemilik.budidaya.store'), [
            'tanaman_id' => $tanaman->id,
            'nama_kegiatan' => 'Penyulaman',
            'tanggal' => '2026-11-03',
            'deskripsi' => 'Menyulam tanaman yang mati',
            'status' => 'rencana',
        ]);

        $response->assertRedirect(route('pemilik.budidaya.index'));
        $this->assertDatabaseHas('kegiatan_budidayas', [
            'tanaman_id' => $tanaman->id,
            'nama_kegiatan' => 'Penyulaman',
            'status' => 'rencana',
        ]);
    }

    public function test_create_form_distinguishes_plants_with_the_same_name_by_type_farm_and_plot(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianUtara = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Utara',
        ]);
        $pertanianSelatan = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Selatan',
        ]);
        $lahanUtara = Lahan::create([
            'pertanian_id' => $pertanianUtara->id,
            'kode_lahan' => 'A-01',
        ]);
        $lahanSelatan = Lahan::create([
            'pertanian_id' => $pertanianSelatan->id,
            'kode_lahan' => 'B-03',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanianUtara->id,
            'lahan_id' => $lahanUtara->id,
            'nama_tanaman' => 'Cabai Rawit',
            'jenis' => 'Rawit Merah',
            'tanggal_tanam' => '2026-10-01',
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Buah mulai matang.',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanianSelatan->id,
            'lahan_id' => $lahanSelatan->id,
            'nama_tanaman' => 'Cabai Rawit',
            'jenis' => 'Rawit Hijau',
        ]);
        Tanaman::factory()->create([
            'nama_tanaman' => 'Cabai Rawit',
            'jenis' => 'Rawit Milik Orang Lain',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.budidaya.create'));

        $response
            ->assertOk()
            ->assertSee('Cabai Rawit (Rawit Merah) - Kebun Utara')
            ->assertSee('Lahan A-01')
            ->assertSee('Cabai Rawit (Rawit Hijau) - Kebun Selatan')
            ->assertSee('Lahan B-03')
            ->assertDontSee('Rawit Milik Orang Lain')
            ->assertSee('detailTanaman[tanamanId].jenis', false)
            ->assertSee('Informasi tanaman akan tampil di sini setelah Anda memilih tanaman.');
    }

    public function test_edit_form_keeps_the_existing_plant_selected_and_displays_its_details(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Kakao',
        ]);
        $lahan = Lahan::create([
            'pertanian_id' => $pertanian->id,
            'kode_lahan' => 'C-02',
        ]);
        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'lahan_id' => $lahan->id,
            'nama_tanaman' => 'Cabai Rawit',
            'jenis' => 'Rawit Lokal',
        ]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.budidaya.edit', $kegiatan));

        $response
            ->assertOk()
            ->assertSee('value="'.$tanaman->id.'" selected', false)
            ->assertSee('Cabai Rawit (Rawit Lokal) - Kebun Kakao')
            ->assertSee('Lahan C-02');
    }

    public function test_rejects_an_activity_for_a_plant_owned_by_another_pemilik(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $tanamanLain = Tanaman::factory()->create();

        $response = $this->actingAs($pemilik)->post(route('pemilik.budidaya.store'), [
            'tanaman_id' => $tanamanLain->id,
            'nama_kegiatan' => 'Penyulaman Asing',
            'tanggal' => '2026-11-03',
            'deskripsi' => null,
            'status' => 'rencana',
        ]);

        $response->assertSessionHasErrors('tanaman_id');
        $this->assertDatabaseMissing('kegiatan_budidayas', ['nama_kegiatan' => 'Penyulaman Asing']);
    }

    public function test_updates_an_owned_activity_and_persists_the_change(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);

        $response = $this->actingAs($pemilik)->put(route('pemilik.budidaya.update', $kegiatan), [
            'tanaman_id' => $tanaman->id,
            'nama_kegiatan' => 'Pemupukan',
            'tanggal' => '2026-11-04',
            'deskripsi' => 'Pupuk organik',
            'status' => 'berlangsung',
        ]);

        $response->assertRedirect(route('pemilik.budidaya.index'));
        $this->assertDatabaseHas('kegiatan_budidayas', [
            'id' => $kegiatan->id,
            'nama_kegiatan' => 'Pemupukan',
            'status' => 'berlangsung',
        ]);
    }

    public function test_returns_404_for_an_activity_from_another_owners_farm(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $kegiatan = KegiatanBudidaya::factory()->create();

        $response = $this->actingAs($pemilik)->get(route('pemilik.budidaya.show', $kegiatan));

        $response->assertNotFound();
    }
}
