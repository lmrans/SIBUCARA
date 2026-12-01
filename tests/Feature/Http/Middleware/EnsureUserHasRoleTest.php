<?php

namespace Tests\Feature\Http\Middleware;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EnsureUserHasRoleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function rutePeran(): array
    {
        return [
            'pemilik' => ['pemilik.dashboard', 'pemilik'],
            'mandor' => ['mandor.dashboard', 'mandor'],
            'pekerja' => ['pekerja.dashboard', 'pekerja'],
        ];
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function peranTidakBerhak(): array
    {
        $kasus = [];

        foreach (self::rutePeran() as $grup => [$routeName, $peranDiizinkan]) {
            foreach (array_keys(User::ROLES) as $peran) {
                if ($peran === $peranDiizinkan) {
                    continue;
                }

                $kasus[$grup.' sebagai '.$peran] = [$routeName, $peran];
            }
        }

        return $kasus;
    }

    #[DataProvider('rutePeran')]
    public function test_peran_yang_benar_dapat_mengakses_rutenya(string $routeName, string $peran): void
    {
        $user = User::factory()->{$peran}()->create();

        $this->actingAs($user)
            ->get(route($routeName))
            ->assertOk();
    }

    #[DataProvider('peranTidakBerhak')]
    public function test_peran_lain_mendapatkan_response_403(string $routeName, string $peran): void
    {
        $user = User::factory()->{$peran}()->create();

        $this->actingAs($user)
            ->get(route($routeName))
            ->assertForbidden();
    }

    #[DataProvider('rutePeran')]
    public function test_tamu_diarahkan_ke_halaman_login(string $routeName, string $peran): void
    {
        $this->get(route($routeName))
            ->assertRedirect(route('login', absolute: false));
    }
}
