<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\Lahan;
use App\Models\Membership;
use App\Models\Panen;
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
     * @return array{0: User, 1: Pertanian}
     */
    private function mandorDenganPertanianAktif(): array
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create();

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        return [$mandor, $pertanian];
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function rolesWithoutBudidayaAccess(): array
    {
        return [
            'pemilik' => ['pemilik'],
            'pekerja' => ['pekerja'],
        ];
    }

    public function test_redirects_guest_to_login(): void
    {
        $response = $this->get(route('mandor.budidaya.index'));

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('rolesWithoutBudidayaAccess')]
    public function test_forbids_users_without_mandor_role(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route('mandor.budidaya.index'));

        $response->assertForbidden();
    }

    public function test_lists_only_plants_from_the_selected_approved_farm(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanianTerpilih = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Terpilih']);
        $pertanianLain = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Lain']);

        Membership::factory()->create([
            'pertanian_id' => $pertanianTerpilih->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);

        $tanamanTerpilih = Tanaman::factory()->create([
            'pertanian_id' => $pertanianTerpilih->id,
            'nama_tanaman' => 'Cabai Kebun Terpilih',
            'status' => 'aktif',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanianLain->id,
            'nama_tanaman' => 'Cabai Kebun Lain',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.index', [
            'pertanian_id' => $pertanianTerpilih->id,
        ]));

        $response
            ->assertOk()
            ->assertSee('Cabai Kebun Terpilih')
            ->assertSee('Kebun Terpilih')
            ->assertDontSee('Cabai Kebun Lain')
            ->assertViewHas('ringkasan', ['total' => 1, 'aktif' => 1]);
        $response->assertSee(route('mandor.budidaya.show', [
            'tanaman' => $tanamanTerpilih,
            'pertanian_id' => $pertanianTerpilih->id,
        ]), false);
    }

    public function test_requires_a_farm_selection_when_mandor_has_multiple_approved_memberships(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanianPertama = Pertanian::factory()->create();
        $pertanianKedua = Pertanian::factory()->create();

        foreach ([$pertanianPertama, $pertanianKedua] as $pertanian) {
            Membership::factory()->create([
                'pertanian_id' => $pertanian->id,
                'user_id' => $mandor->id,
                'status' => 'disetujui',
            ]);
        }

        Tanaman::factory()->create([
            'pertanian_id' => $pertanianPertama->id,
            'nama_tanaman' => 'Tanaman Harus Dipilih',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.index'));

        $response
            ->assertOk()
            ->assertSee('Pilih pertanian untuk melihat data budidaya.')
            ->assertDontSee('Tanaman Harus Dipilih');
    }

    public function test_returns_404_for_a_farm_without_an_approved_membership(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanianLain = Pertanian::factory()->create();

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.index', [
            'pertanian_id' => $pertanianLain->id,
        ]));

        $response->assertNotFound();
    }

    public function test_shows_empty_state_when_selected_farm_has_no_plants(): void
    {
        [$mandor] = $this->mandorDenganPertanianAktif();

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.index'));

        $response
            ->assertOk()
            ->assertSee('Belum ada data budidaya pada pertanian ini.');
    }

    public function test_searches_and_filters_plants_by_their_recorded_status(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();
        $this->travelTo('2026-12-03 12:00:00');

        Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Rawit Aktif',
            'tanggal_tanam' => '2026-11-20',
            'status' => 'aktif',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Rawit Nonaktif',
            'tanggal_tanam' => '2026-11-20',
            'status' => 'nonaktif',
        ]);
        Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Tomat Nonaktif',
            'status' => 'nonaktif',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.index', [
            'search' => 'Cabai',
            'status' => 'nonaktif',
        ]));

        $response
            ->assertOk()
            ->assertSee('Cabai Rawit Nonaktif')
            ->assertDontSee('Cabai Rawit Aktif')
            ->assertDontSee('Tomat Nonaktif')
            ->assertSee('13 hari')
            ->assertViewHas('ringkasan', ['total' => 3, 'aktif' => 1]);
    }

    public function test_shows_read_only_detail_with_available_history_and_related_tasks(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();
        $pekerja = User::factory()->pekerja()->create();
        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => 'Cabai Detail',
            'tanggal_tanam' => '2026-11-20',
        ]);
        $kegiatan = KegiatanBudidaya::factory()->create([
            'tanaman_id' => $tanaman->id,
            'nama_kegiatan' => 'Pemupukan pertama',
        ]);
        $tugas = $kegiatan->tugas()->create([
            'dibuat_oleh' => $mandor->id,
            'ditugaskan_ke' => $pekerja->id,
            'judul_tugas' => 'Memupuk cabai',
            'deskripsi' => 'Pupuk organik',
            'prioritas' => 'sedang',
            'status' => 'berlangsung',
        ]);
        JadwalPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'tanggal' => '2026-12-01',
        ]);
        Panen::factory()->create([
            'tanaman_id' => $tanaman->id,
            'tanggal_panen' => '2026-12-02',
            'jumlah' => 4,
            'satuan' => 'kg',
            'kualitas' => 'A',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.show', [
            'tanaman' => $tanaman,
            'pertanian_id' => $pertanian->id,
        ]));

        $response
            ->assertOk()
            ->assertSee('Cabai Detail')
            ->assertSee('Pemupukan pertama')
            ->assertSee('Memupuk cabai')
            ->assertSee($pekerja->name)
            ->assertSee('4.00 kg')
            ->assertSee('Belum tersedia')
            ->assertDontSee('Edit')
            ->assertDontSee('Hapus');
    }

    public function test_shows_saved_plot_photo_growth_stage_and_current_condition(): void
    {
        Storage::fake('public');

        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();
        $lahan = Lahan::create([
            'pertanian_id' => $pertanian->id,
            'kode_lahan' => 'A-01',
        ]);
        $foto = 'tanaman/cabai-detail.jpg';
        Storage::disk('public')->put($foto, 'foto tanaman');
        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'lahan_id' => $lahan->id,
            'nama_tanaman' => 'Cabai Berbuah',
            'foto' => $foto,
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Daun hijau dan buah mulai matang.',
        ]);

        $indexResponse = $this->actingAs($mandor)->get(route('mandor.budidaya.index'));

        $indexResponse
            ->assertOk()
            ->assertSee('A-01')
            ->assertSee('Berbuah')
            ->assertSee('Daun hijau dan buah mulai matang.')
            ->assertSee(Storage::disk('public')->url($foto), false);

        $detailResponse = $this->actingAs($mandor)->get(route('mandor.budidaya.show', [
            'tanaman' => $tanaman,
            'pertanian_id' => $pertanian->id,
        ]));

        $detailResponse
            ->assertOk()
            ->assertSee('A-01')
            ->assertSee('Berbuah')
            ->assertSee('Daun hijau dan buah mulai matang.')
            ->assertSee(Storage::disk('public')->url($foto), false)
            ->assertDontSee('Edit')
            ->assertDontSee('Hapus');
    }

    public function test_returns_404_when_detail_plant_is_not_in_the_selected_farm(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();
        $tanamanLain = Tanaman::factory()->create(['nama_tanaman' => 'Tanaman Luar']);

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.show', [
            'tanaman' => $tanamanLain,
            'pertanian_id' => $pertanian->id,
        ]));

        $response->assertNotFound();
    }

    public function test_escapes_plant_names_in_the_budidaya_list(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();
        Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'nama_tanaman' => '<script>alert(1)</script>',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.budidaya.index'));

        $response
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_rejects_mutation_requests_for_mandor_budidaya(): void
    {
        [$mandor, $pertanian] = $this->mandorDenganPertanianAktif();
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $detailUrl = route('mandor.budidaya.show', [
            'tanaman' => $tanaman,
            'pertanian_id' => $pertanian->id,
        ]);

        $this->actingAs($mandor)->post(route('mandor.budidaya.index'))->assertMethodNotAllowed();
        $this->actingAs($mandor)->put($detailUrl, [])->assertMethodNotAllowed();
        $this->actingAs($mandor)->delete($detailUrl)->assertMethodNotAllowed();

        $this->actingAs($mandor)->get('/mandor/tanaman/create')->assertNotFound();
        $this->actingAs($mandor)->get('/mandor/kegiatan/create')->assertNotFound();
    }
}
