<?php

namespace Tests\Feature;

use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AppLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_pemilik_menyorot_tautan_dashboard_dan_menyediakan_pencarian_menu(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $response = $this->actingAs($pemilik)->get(route('pemilik.dashboard'));

        $response->assertOk()->assertSee('id="pencarian-menu-pemilik"', false);
        $halaman = $this->bacaHalaman($response->getContent());
        $this->assertSame(
            route('pemilik.dashboard'),
            $halaman->evaluate('string(//aside[@id="app-sidebar"]//a[@aria-current="page"]/@href)')
        );
        $this->assertSame(
            route('pemilik.laporan-pertanian.index'),
            $halaman->evaluate('string(//dialog[@id="pencarian-menu-pemilik"]//a[span="Laporan Pertanian"]/@href)')
        );
    }

    public function test_form_penjualan_membuka_kelompok_yang_aktif_dan_memberi_jalan_kembali_ke_daftar(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $response = $this->actingAs($pemilik)->get(route('pemilik.penjualan.create'));

        $response->assertOk();
        $halaman = $this->bacaHalaman($response->getContent());
        $this->assertSame(
            route('pemilik.penjualan.index'),
            $halaman->evaluate('string(//aside[@id="app-sidebar"]//details[@open]//a[@aria-current="location"]/@href)')
        );
        $this->assertSame(
            route('pemilik.penjualan.index'),
            $halaman->evaluate('string(//nav[@aria-label="Lokasi halaman"]/a/@href)')
        );
    }

    #[TestWith(['mandor', 'mandor.budidaya.index'])]
    #[TestWith(['pekerja', 'pekerja.tugas.index'])]
    public function test_peran_lain_menampilkan_navigasi_sesuai_perannya(string $role, string $route): void
    {
        $pengguna = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($pengguna)->get(route('profile.edit'));

        $response->assertOk()
            ->assertSee(route($route))
            ->assertDontSee('id="pencarian-menu-pemilik"', false);
    }

    private function bacaHalaman(string $html): DOMXPath
    {
        $dokumen = new DOMDocument;
        $dokumen->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);

        return new DOMXPath($dokumen);
    }
}
