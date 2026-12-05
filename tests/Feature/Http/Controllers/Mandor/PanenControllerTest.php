<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\Lahan;
use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanenControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_shows_plant_identity_and_harvest_guidance(): void
    {
        $mandor = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Utama']);
        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $mandor->id,
            'status' => 'disetujui',
        ]);
        $lahan = Lahan::create([
            'pertanian_id' => $pertanian->id,
            'kode_lahan' => 'A-01',
        ]);
        $tanaman = Tanaman::factory()->create([
            'pertanian_id' => $pertanian->id,
            'lahan_id' => $lahan->id,
            'nama_tanaman' => 'Cabai Rawit',
            'jenis' => 'Rawit Hijau',
            'jumlah' => 120,
            'tanggal_tanam' => '2026-09-10',
            'status' => 'aktif',
            'tahap_pertumbuhan' => 'berbuah',
            'kondisi_tanaman' => 'Daun sehat, buah mulai merah.',
        ]);

        $response = $this->actingAs($mandor)->get(route('mandor.panen.create'));

        $response
            ->assertOk()
            ->assertSee('Tanaman yang dipanen')
            ->assertSee($tanaman->nama_tanaman.' ('.$tanaman->jenis.')', false)
            ->assertSee($pertanian->nama_pertanian)
            ->assertSee($lahan->kode_lahan)
            ->assertSee('Jumlah tanaman awal')
            ->assertSee('120 tanaman')
            ->assertSee('Daun sehat, buah mulai merah.')
            ->assertSee('Catat jumlah hasil yang dipetik, bukan jumlah tanaman yang ditanam.')
            ->assertSee('Catatan panen dapat dipilih saat mencatat penjualan.');
    }

    public function test_create_explains_when_no_plant_is_available(): void
    {
        $mandor = User::factory()->mandor()->create();

        $response = $this->actingAs($mandor)->get(route('mandor.panen.create'));

        $response
            ->assertOk()
            ->assertSee('Belum ada data tanaman pada pertanian yang Anda kelola.')
            ->assertSee('Pilih Tanaman Terlebih Dahulu')
            ->assertSee('disabled', false);
    }
}
