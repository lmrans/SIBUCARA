<?php

namespace Tests\Feature\Http\Controllers\Mandor;

use App\Models\Membership;
use App\Models\Pertanian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders_dashboard_for_mandor_with_approved_membership(): void
    {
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
}
