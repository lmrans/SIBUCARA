<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders_dashboard_for_mandor_with_approved_membership(): void
    {
        config()->set('services.openweathermap.key', null);
        Http::preventStrayRequests();

        $user = User::factory()->mandor()->create();

        Membership::factory()->create([
            'user_id' => $user->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($user)->get(route('mandor.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Dashboard Mandor')
            ->assertViewHas('ringkasan');
    }

    public function test_shows_registration_invitation_when_mandor_has_no_approved_membership(): void
    {
        $user = User::factory()->mandor()->create();

        $response = $this->actingAs($user)->get(route('mandor.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Daftar ke pertanian')
            ->assertSee('terlebih dahulu')
            ->assertSee('Daftar Sekarang')
            ->assertSee(route('mandor.pengajuan.index'))
            ->assertDontSee('Dashboard Mandor')
            ->assertViewHas('pengajuanTerbaru', null);
    }

    public function test_shows_pending_application_status_before_dashboard_access(): void
    {
        $user = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Menanti']);
        $pengajuan = Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $user->id,
            'status' => 'menunggu',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('mandor.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Kebun Menanti')
            ->assertSee('Menunggu')
            ->assertSee('Pengajuan Anda sedang menunggu persetujuan pemilik pertanian.')
            ->assertSee(route('mandor.pengajuan.index'))
            ->assertDontSee('Dashboard Mandor')
            ->assertViewHas('pengajuanTerbaru', fn (?Membership $pengajuanTerbaru): bool => $pengajuanTerbaru?->is($pengajuan) === true);
    }

    public function test_shows_rejected_application_and_reapply_invitation(): void
    {
        $user = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Ditolak']);
        $pengajuan = Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $user->id,
            'status' => 'ditolak',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('mandor.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Kebun Ditolak')
            ->assertSee('Ditolak')
            ->assertSee('Pengajuan Anda belum disetujui. Anda dapat mengajukan ke pertanian lain.')
            ->assertSee('Daftar Sekarang')
            ->assertDontSee('Dashboard Mandor')
            ->assertViewHas('pengajuanTerbaru', fn (?Membership $pengajuanTerbaru): bool => $pengajuanTerbaru?->is($pengajuan) === true);
    }

    public function test_shows_terminated_contract_and_reapply_invitation(): void
    {
        $user = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create(['nama_pertanian' => 'Kebun Diputus']);
        $pengajuan = Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $user->id,
            'status' => 'diputus',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('mandor.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Kebun Diputus')
            ->assertSee('Diputus')
            ->assertSee('Kontrak Anda dengan pertanian ini telah diputus. Akun Anda tetap aktif dan Anda dapat mengajukan ke pertanian lain.')
            ->assertSee('Daftar Sekarang')
            ->assertDontSee('Dashboard Mandor')
            ->assertViewHas('pengajuanTerbaru', fn (?Membership $pengajuanTerbaru): bool => $pengajuanTerbaru?->is($pengajuan) === true);
    }

    public function test_displays_the_weather_forecast_for_the_assigned_farm(): void
    {
        Cache::flush();
        config()->set('services.openweathermap.key', 'test-key');
        Http::preventStrayRequests();
        Http::fake([
            'api.openweathermap.org/data/2.5/forecast*' => Http::response([
                'list' => [
                    [
                        'dt_txt' => '2026-12-03 12:00:00',
                        'main' => ['temp' => 27.5, 'humidity' => 78],
                        'rain' => ['3h' => 2.4],
                    ],
                ],
            ]),
        ]);

        $user = User::factory()->mandor()->create();
        $pertanian = Pertanian::factory()->create([
            'nama_pertanian' => 'Kebun Cuaca',
            'lokasi' => 'Bandung',
        ]);

        Membership::factory()->create([
            'pertanian_id' => $pertanian->id,
            'user_id' => $user->id,
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($user)->get(route('mandor.dashboard'));

        $response
            ->assertOk()
            ->assertSee('28°C')
            ->assertSee('78%')
            ->assertSee('2.4 mm')
            ->assertViewHas('cuaca', fn (array $cuaca): bool => $cuaca['status'] === 'ok'
                && $cuaca['lokasi'] === 'Bandung');
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.openweathermap.org/data/2.5/forecast?q=Bandung&appid=test-key&units=metric');
    }
}
