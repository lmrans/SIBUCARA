<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_menampilkan_lahan_terdaftar_beserta_luas_dan_pekerja(): void
    {
        Cache::flush();
        config()->set('services.openweathermap.key', null);

        $pemilik = User::factory()->pemilik()->create();
        $lahan = Pertanian::factory()->create([
            'pemilik_id' => $pemilik->id,
            'nama_pertanian' => 'Kebun Cabai Malunda',
            'lokasi' => 'Malunda',
            'luas_lahan' => 2.5,
            'satuan_luas' => 'hektar',
            'deskripsi' => 'Lahan cabai rawit di Malunda.',
        ]);
        Membership::factory()->create([
            'pertanian_id' => $lahan->id,
            'user_id' => User::factory()->pekerja()->create()->id,
            'status' => 'disetujui',
        ]);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('Kebun Cabai Malunda')
            ->assertSee('Malunda')
            ->assertSee('2,50 ha')
            ->assertSee('1 anggota bergabung')
            ->assertDontSee('Lahan Cabai Merah');
    }

    public function test_menjumlahkan_luas_lahan_dari_satuan_yang_berbeda(): void
    {
        Cache::flush();
        config()->set('services.openweathermap.key', null);

        Pertanian::factory()->create([
            'luas_lahan' => 1,
            'satuan_luas' => 'hektar',
        ]);
        Pertanian::factory()->create([
            'luas_lahan' => 500,
            'satuan_luas' => 'meter_persegi',
        ]);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('1,05 ha');
    }

    public function test_menampilkan_status_kosong_saat_belum_ada_lahan(): void
    {
        Cache::flush();
        config()->set('services.openweathermap.key', null);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('Belum ada lahan terdaftar')
            ->assertSee('Belum ada lahan dengan lokasi yang dapat digunakan untuk prakiraan cuaca.')
            ->assertDontSee('Lahan Cabai Merah');
    }

    public function test_menampilkan_prakiraan_cuaca_untuk_lokasi_lahan_terbaru(): void
    {
        Cache::flush();
        config()->set('services.openweathermap.key', 'test-key');
        Http::preventStrayRequests();
        Http::fake([
            'api.openweathermap.org/data/2.5/forecast*' => Http::response([
                'list' => [
                    [
                        'dt_txt' => '2026-12-03 06:00:00',
                        'main' => ['temp' => 31.4, 'humidity' => 78],
                        'weather' => [['main' => 'Rain']],
                    ],
                    [
                        'dt_txt' => '2026-12-04 06:00:00',
                        'main' => ['temp' => 30.2, 'humidity' => 80],
                        'weather' => [['main' => 'Clear']],
                    ],
                    [
                        'dt_txt' => '2026-12-05 06:00:00',
                        'main' => ['temp' => 29.7, 'humidity' => 82],
                        'weather' => [['main' => 'Clouds']],
                    ],
                ],
            ]),
        ]);

        Pertanian::factory()->create([
            'lokasi' => 'Mamuju',
            'created_at' => now()->subDay(),
        ]);
        Pertanian::factory()->create([
            'lokasi' => 'Majene',
            'created_at' => now(),
        ]);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertViewHas(
                'cuaca',
                fn (array $cuaca): bool => $cuaca['status'] === 'ok'
                    && $cuaca['lokasi'] === 'Majene, Sulawesi Barat'
            )
            ->assertSee('31°C')
            ->assertSee('Hujan');

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.openweathermap.org/data/2.5/forecast?lat=-3.5403&lon=118.9707&appid=test-key&units=metric');
    }

    public function test_menampilkan_pesan_saat_prakiraan_cuaca_tidak_tersedia(): void
    {
        Cache::flush();
        config()->set('services.openweathermap.key', null);
        Http::preventStrayRequests();

        Pertanian::factory()->create([
            'lokasi' => 'Majene',
        ]);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('Prakiraan cuaca belum tersedia untuk lokasi lahan saat ini.');

        Http::assertNothingSent();
    }

    public function test_meng_escape_nama_lahan_yang_berisi_html(): void
    {
        Cache::flush();
        config()->set('services.openweathermap.key', null);

        Pertanian::factory()->create([
            'nama_pertanian' => '<script>alert("x")</script>',
        ]);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertDontSee('<script>alert("x")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', false);
    }
}
