<?php

namespace Tests\Feature\Http\Controllers\Pemilik;

use App\Models\KegiatanBudidaya;
use App\Models\Lahan;
use App\Models\Panen;
use App\Models\Penjualan;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TanamanControllerTest extends TestCase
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

    public function test_lists_only_plants_from_the_owned_farms(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Rawit Milik Sendiri',
        ]);
        Tanaman::factory()->create(['nama_tanaman' => 'Cabai Rawit Pemilik Lain']);

        $response = $this->actingAs($pemilik)->get(route('pemilik.tanaman.index'));

        $response
            ->assertOk()
            ->assertSee('Cabai Rawit Milik Sendiri')
            ->assertDontSee('Cabai Rawit Pemilik Lain');
    }

    public function test_filters_plants_to_the_selected_owned_farm(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianTerpilih = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Kakao',
        ]);
        $pertanianLain = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $tanamanTerpilih = Tanaman::factory()->create([
            'pertanian_id' => $pertanianTerpilih->id,
            'nama_tanaman' => 'A Kakao Terpilih',
        ]);
        foreach (range(1, 10) as $index) {
            Tanaman::factory()->create([
                'pertanian_id' => $pertanianTerpilih->id,
                'nama_tanaman' => 'Kakao Tambahan '.$index,
            ]);
        }
        Tanaman::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'nama_tanaman' => 'Cabai Tidak Terpilih',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.tanaman.index', [
            'pertanian_id' => $pertanianTerpilih->id,
        ]));

        $response
            ->assertOk()
            ->assertSee('Kakao Terpilih')
            ->assertDontSee('Cabai Tidak Terpilih')
            ->assertSee('value="'.$pertanianTerpilih->id.'" selected', false)
            ->assertSee(route('pemilik.tanaman.show', $tanamanTerpilih), false)
            ->assertSee('pertanian_id='.$pertanianTerpilih->id.'&amp;page=2', false);
    }

    public function test_rejects_a_plant_list_filter_for_another_owners_farm(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianAsing = Pertanian::factory()->create();

        $response = $this->actingAs($pemilik)->get(route('pemilik.tanaman.index', [
            'pertanian_id' => $pertanianAsing->id,
        ]));

        $response->assertSessionHasErrors('pertanian_id');
    }

    public function test_redirects_guests_to_login(): void
    {
        $response = $this->get(route('pemilik.tanaman.index'));

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('unprivilegedRoles')]
    public function test_returns_403_for_unprivileged_roles(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route('pemilik.tanaman.index'));

        $response->assertForbidden();
    }

    public function test_creates_a_plant_in_an_owned_farm(): void
    {
        Storage::fake('public');

        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);

        $response = $this->actingAs($pemilik)->post(route('pemilik.tanaman.store'), [
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Rawit Baru',
            'jenis' => 'Cabai Rawit',
            'jumlah' => 25,
            'tanggal_tanam' => '2026-11-01',
            'status' => 'aktif',
            'kode_lahan' => 'Petak A-01',
            'tahap_pertumbuhan' => 'vegetatif',
            'kondisi_tanaman' => 'Daun tumbuh sehat.',
            'foto' => UploadedFile::fake()->image('cabai.png'),
        ]);

        $response->assertRedirect(route('pemilik.tanaman.index'));
        $this->assertDatabaseHas('tanamen', [
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Rawit Baru',
            'status' => 'aktif',
            'tahap_pertumbuhan' => 'vegetatif',
            'kondisi_tanaman' => 'Daun tumbuh sehat.',
        ]);

        $tanaman = Tanaman::where('nama_tanaman', 'Cabai Rawit Baru')->firstOrFail();
        $this->assertSame('Petak A-01', $tanaman->lahan->kode_lahan);
        $this->assertNotNull($tanaman->foto);
        Storage::disk('public')->assertExists($tanaman->foto);
        $this->assertDatabaseHas('lahans', [
            'pertanian_id' => $pertanian->id,
            'kode_lahan' => 'Petak A-01',
        ]);
    }

    public function test_rejects_unknown_growth_stage_and_non_image_upload(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);

        $response = $this->actingAs($pemilik)->post(route('pemilik.tanaman.store'), [
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Tidak Valid',
            'jenis' => 'Cabai Rawit',
            'jumlah' => 25,
            'tanggal_tanam' => '2026-11-01',
            'status' => 'aktif',
            'tahap_pertumbuhan' => 'tahap_rekaan',
            'foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors(['tahap_pertumbuhan', 'foto']);
        $this->assertDatabaseMissing('tanamen', ['nama_tanaman' => 'Cabai Tidak Valid']);
    }

    public function test_reuses_plot_code_only_within_the_same_farm(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianPertama = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $pertanianKedua = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);

        foreach ([$pertanianPertama, $pertanianPertama, $pertanianKedua] as $index => $pertanian) {
            $this->actingAs($pemilik)->post(route('pemilik.tanaman.store'), [
                'pertanian_id' => $pertanian->id,
                'nama_tanaman' => 'Tanaman Petak '.$index,
                'jenis' => 'Sayuran',
                'jumlah' => 10,
                'tanggal_tanam' => '2026-11-01',
                'status' => 'aktif',
                'kode_lahan' => 'A-01',
            ])->assertRedirect(route('pemilik.tanaman.index'));
        }

        $this->assertDatabaseCount('lahans', 2);
        $this->assertDatabaseHas('lahans', [
            'pertanian_id' => $pertanianPertama->id,
            'kode_lahan' => 'A-01',
        ]);
        $this->assertDatabaseHas('lahans', [
            'pertanian_id' => $pertanianKedua->id,
            'kode_lahan' => 'A-01',
        ]);
    }

    public function test_rejects_a_plant_in_a_farm_owned_by_another_pemilik(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanianLain = Pertanian::factory()->create();

        $response = $this->actingAs($pemilik)->post(route('pemilik.tanaman.store'), [
            'pertanian_id' => $pertanianLain->id,
            'nama_tanaman' => 'Cabai Rawit Asing',
            'jenis' => 'Cabai Rawit',
            'jumlah' => 25,
            'tanggal_tanam' => '2026-11-01',
            'status' => 'aktif',
        ]);

        $response->assertSessionHasErrors('pertanian_id');
        $this->assertDatabaseMissing('tanamen', ['nama_tanaman' => 'Cabai Rawit Asing']);
    }

    public function test_updates_an_owned_plant_and_persists_the_change(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);

        $response = $this->actingAs($pemilik)->put(route('pemilik.tanaman.update', $tanaman), [
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Rawit Diperbarui',
            'jenis' => 'Cabai Rawit',
            'jumlah' => 30,
            'tanggal_tanam' => '2026-11-02',
            'status' => 'nonaktif',
            'kode_lahan' => 'Petak B-02',
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Buah mulai matang.',
        ]);

        $response->assertRedirect(route('pemilik.tanaman.index'));
        $this->assertDatabaseHas('tanamen', [
            'id' => $tanaman->id,
            'nama_tanaman' => 'Cabai Rawit Diperbarui',
            'status' => 'nonaktif',
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Buah mulai matang.',
        ]);
        $this->assertSame('Petak B-02', $tanaman->fresh()->lahan->kode_lahan);
    }

    public function test_replaces_and_removes_a_plant_photo(): void
    {
        Storage::fake('public');

        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $fotoLama = UploadedFile::fake()->image('lama.png')->store('tanaman', 'public');
        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'foto' => $fotoLama,
        ]);

        $payload = [
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => $tanaman->nama_tanaman,
            'jenis' => $tanaman->jenis,
            'jumlah' => $tanaman->jumlah,
            'tanggal_tanam' => $tanaman->tanggal_tanam->format('Y-m-d'),
            'status' => $tanaman->status,
        ];

        $this->actingAs($pemilik)->put(route('pemilik.tanaman.update', $tanaman), [
            ...$payload,
            'foto' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect(route('pemilik.tanaman.index'));

        $fotoBaru = $tanaman->fresh()->foto;
        $this->assertNotSame($fotoLama, $fotoBaru);
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($fotoBaru);

        $this->actingAs($pemilik)->put(route('pemilik.tanaman.update', $tanaman), [
            ...$payload,
            'hapus_foto' => '1',
        ])->assertRedirect(route('pemilik.tanaman.index'));

        $this->assertNull($tanaman->fresh()->foto);
        Storage::disk('public')->assertMissing($fotoBaru);
    }

    public function test_deletes_an_owned_plant(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);

        $response = $this->actingAs($pemilik)->delete(route('pemilik.tanaman.destroy', $tanaman));

        $response->assertRedirect(route('pemilik.tanaman.index'));
        $this->assertDatabaseMissing('tanamen', ['id' => $tanaman->id]);
    }

    public function test_tanaman_dengan_penjualan_tidak_dapat_dipindahkan_atau_dihapus(): void
    {
        Storage::fake('public');
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->for($pemilik, 'pemilik')->create();
        $pertanianBaru = Pertanian::factory()->for($pemilik, 'pemilik')->create();
        $tanaman = Tanaman::factory()->for($pertanian)->create();
        $panen = Panen::factory()->for($tanaman)->create(['jumlah' => 50]);
        $penjualan = Penjualan::factory()->for($panen)->create(['jumlah' => 20]);

        $this->actingAs($pemilik)->put(route('pemilik.tanaman.update', $tanaman), [
            'pertanian_id' => $pertanianBaru->id,
            'nama_tanaman' => $tanaman->nama_tanaman,
            'jenis' => $tanaman->jenis,
            'jumlah' => $tanaman->jumlah,
            'tanggal_tanam' => $tanaman->tanggal_tanam->format('Y-m-d'),
            'status' => $tanaman->status,
            'foto' => UploadedFile::fake()->image('pengganti.png'),
        ])->assertSessionHasErrors('pertanian_id');
        Storage::disk('public')->assertDirectoryEmpty('tanaman');

        $this->delete(route('pemilik.tanaman.destroy', $tanaman))->assertSessionHasErrors('tanaman_id');
        $this->assertDatabaseHas('tanamen', ['id' => $tanaman->id, 'pertanian_id' => $pertanian->id]);
        $this->assertDatabaseHas('penjualans', ['id' => $penjualan->id, 'panen_id' => $panen->id]);
    }

    public function test_returns_404_for_a_plant_from_another_owners_farm(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $tanaman = Tanaman::factory()->create();

        $response = $this->actingAs($pemilik)->get(route('pemilik.tanaman.show', $tanaman));

        $response->assertNotFound();
    }

    public function test_plant_detail_shows_age_cultivation_history_and_harvests(): void
    {
        $this->travelTo('2026-12-04 12:00:00');

        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $lahan = Lahan::create([
            'pertanian_id' => $pertanian->id,
            'kode_lahan' => 'C-03',
        ]);
        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'lahan_id' => $lahan->id,
            'tanggal_tanam' => '2026-11-20',
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Buah mulai matang.',
        ]);
        KegiatanBudidaya::factory()->create([
            'tanaman_id' => $tanaman->id,
            'nama_kegiatan' => 'Pemupukan awal',
            'tanggal' => '2026-11-25',
            'status' => 'selesai',
        ]);
        Panen::factory()->create([
            'tanaman_id' => $tanaman->id,
            'tanggal_panen' => '2026-12-01',
            'jumlah' => 3.5,
            'satuan' => 'kg',
            'kualitas' => 'A',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.tanaman.show', $tanaman));

        $response
            ->assertOk()
            ->assertSee('C-03')
            ->assertSee('14 hari')
            ->assertSee('Berbuah')
            ->assertSee('Buah mulai matang.')
            ->assertSee('Pemupukan awal')
            ->assertSee('Selesai')
            ->assertSee('3.50 kg')
            ->assertSee('01 Dec 2026')
            ->assertSee(route('pemilik.budidaya.index', ['pertanian_id' => $pertanian->id]), false);
    }
}
