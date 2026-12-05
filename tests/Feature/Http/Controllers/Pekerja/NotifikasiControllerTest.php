<?php

namespace Tests\Feature\Http\Controllers\Pekerja;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class NotifikasiControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Notifikasi}
     */
    private function pekerjaDanNotifikasi(string $statusBaca = 'belum_dibaca'): array
    {
        $pekerja = User::factory()->pekerja()->create();
        $notifikasi = Notifikasi::factory()->create([
            'user_id' => $pekerja->id,
            'judul' => 'Notifikasi saya',
            'status_baca' => $statusBaca,
        ]);

        return [$pekerja, $notifikasi];
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('pekerja.notifikasi.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_user_who_is_not_pekerja(): void
    {
        $mandor = User::factory()->mandor()->create();
        $notifikasi = Notifikasi::factory()->create();

        $this->actingAs($mandor)->get(route('pekerja.notifikasi.index'))->assertForbidden();
        $this->actingAs($mandor)
            ->put(route('pekerja.notifikasi.update', $notifikasi))
            ->assertForbidden();
        $this->actingAs($mandor)
            ->post(route('pekerja.notifikasi.tandai-semua-dibaca'))
            ->assertForbidden();
    }

    public function test_index_hanya_menampilkan_notifikasi_milik_sendiri(): void
    {
        [$pekerja, $notifikasi] = $this->pekerjaDanNotifikasi();
        Notifikasi::factory()->create([
            'user_id' => $pekerja->id,
            'judul' => 'Notifikasi dibaca',
            'status_baca' => 'dibaca',
        ]);
        Notifikasi::factory()->create([
            'user_id' => User::factory()->pekerja()->create()->id,
            'judul' => 'Notifikasi orang lain',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.notifikasi.index'));

        $response
            ->assertOk()
            ->assertSee('Notifikasi saya')
            ->assertSee('Notifikasi dibaca')
            ->assertDontSee('Notifikasi orang lain');
    }

    public function test_navigation_shows_only_the_current_workers_unread_notifications(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $notifikasi = Notifikasi::factory()->create([
            'user_id' => $pekerja->id,
            'judul' => 'Lamaran Pekerja Disetujui',
            'pesan' => 'Lamaran Anda telah disetujui.',
        ]);
        Notifikasi::factory()->create([
            'user_id' => $pekerja->id,
            'judul' => 'Notifikasi Sudah Dibaca',
            'status_baca' => 'dibaca',
        ]);
        Notifikasi::factory()->create([
            'judul' => 'Notifikasi Pekerja Lain',
        ]);

        $response = $this->actingAs($pekerja)->get(route('pekerja.pengajuan.index'));

        $response
            ->assertOk()
            ->assertSee('1 belum dibaca')
            ->assertSee('Lamaran Pekerja Disetujui')
            ->assertSee('Lamaran Anda telah disetujui.')
            ->assertSee(route('pekerja.notifikasi.update', $notifikasi))
            ->assertDontSee('Notifikasi Sudah Dibaca')
            ->assertDontSee('Notifikasi Pekerja Lain');
    }

    public function test_pekerja_dapat_menandai_notifikasinya_sudah_dibaca(): void
    {
        [$pekerja, $notifikasi] = $this->pekerjaDanNotifikasi();

        $response = $this->actingAs($pekerja)->put(route('pekerja.notifikasi.update', $notifikasi));

        $response->assertRedirect(route('pekerja.notifikasi.index'));

        $this->assertDatabaseHas('notifikasis', [
            'id' => $notifikasi->id,
            'status_baca' => 'dibaca',
        ]);
    }

    public function test_navigasi_pekerja_membatasi_pratinjau_notifikasi_dan_query(): void
    {
        $pekerja = User::factory()->pekerja()->create();
        $notifikasis = Notifikasi::factory()->count(12)->for($pekerja)->create(['status_baca' => 'belum_dibaca']);

        $this->actingAs($pekerja);
        DB::enableQueryLog();
        try {
            $response = $this->get(route('profile.edit'));
            $jumlahQuery = count(DB::getQueryLog());
        } finally {
            DB::disableQueryLog();
            DB::flushQueryLog();
        }

        $response->assertOk()
            ->assertSee('12 belum dibaca')
            ->assertSee(route('pekerja.notifikasi.update', $notifikasis->last()))
            ->assertDontSee('action="'.route('pekerja.notifikasi.update', $notifikasis->first()).'"', false);
        $this->assertLessThanOrEqual(2, $jumlahQuery);
    }

    public function test_tidak_dapat_menandai_notifikasi_orang_lain_sudah_dibaca(): void
    {
        [$pekerja] = $this->pekerjaDanNotifikasi();
        $notifikasiLain = Notifikasi::factory()->create([
            'user_id' => User::factory()->pekerja()->create()->id,
            'status_baca' => 'belum_dibaca',
        ]);

        $response = $this->actingAs($pekerja)->put(route('pekerja.notifikasi.update', $notifikasiLain));

        $response->assertNotFound();

        $this->assertDatabaseHas('notifikasis', [
            'id' => $notifikasiLain->id,
            'status_baca' => 'belum_dibaca',
        ]);
    }

    public function test_tandai_semua_dibaca_hanya_mengubah_notifikasi_milik_sendiri(): void
    {
        [$pekerja, $notifikasi] = $this->pekerjaDanNotifikasi();
        $notifikasiDibaca = Notifikasi::factory()->create([
            'user_id' => $pekerja->id,
            'status_baca' => 'dibaca',
        ]);
        $notifikasiLain = Notifikasi::factory()->create([
            'user_id' => User::factory()->pekerja()->create()->id,
            'status_baca' => 'belum_dibaca',
        ]);

        $response = $this->actingAs($pekerja)->post(route('pekerja.notifikasi.tandai-semua-dibaca'));

        $response->assertRedirect(route('pekerja.notifikasi.index'));

        $this->assertDatabaseHas('notifikasis', [
            'id' => $notifikasi->id,
            'status_baca' => 'dibaca',
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id' => $notifikasiDibaca->id,
            'status_baca' => 'dibaca',
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id' => $notifikasiLain->id,
            'status_baca' => 'belum_dibaca',
        ]);
    }

    public function test_pekerja_tidak_dapat_membuat_notifikasi(): void
    {
        $routeNames = [
            'pekerja.notifikasi.create',
            'pekerja.notifikasi.store',
            'pekerja.notifikasi.edit',
            'pekerja.notifikasi.destroy',
        ];

        foreach ($routeNames as $routeName) {
            $this->assertFalse(Route::has($routeName), $routeName.' tidak boleh tersedia untuk Pekerja.');
        }
    }
}
