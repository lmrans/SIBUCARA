<?php

namespace Tests\Feature\Http\Controllers\Pemilik;

use App\Models\JadwalPekerjaan;
use App\Models\KegiatanBudidaya;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_detail_displays_a_schedule_with_only_an_end_time(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $pertanian = Pertanian::factory()->create(['pemilik_id' => $pemilik->id]);
        $tanaman = Tanaman::factory()->create(['pertanian_id' => $pertanian->id]);
        $kegiatan = KegiatanBudidaya::factory()->create(['tanaman_id' => $tanaman->id]);
        $tugas = Tugas::factory()->create([
            'budidaya_id' => $kegiatan->id,
            'judul_tugas' => 'Tugas dengan waktu selesai saja',
        ]);
        JadwalPekerjaan::factory()->create([
            'tugas_id' => $tugas->id,
            'tanggal' => '2026-11-20',
            'waktu_mulai' => null,
            'waktu_selesai' => '10:00:00',
        ]);

        $response = $this->actingAs($pemilik)->get(route('pemilik.tugas.show', $tugas));

        $response
            ->assertOk()
            ->assertSee($tugas->judul_tugas)
            ->assertSee('Selesai 10:00');
    }
}
