<?php

namespace Tests\Feature\Seeders;

use App\Models\User;
use Database\Seeders\DummyWorkerMandorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class DummyWorkerMandorSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_ten_active_unassigned_accounts_for_each_role(): void
    {
        $this->seed(DummyWorkerMandorSeeder::class);

        $pekerja = User::query()->where('role', 'pekerja')->orderBy('email')->get();
        $mandor = User::query()->where('role', 'mandor')->orderBy('email')->get();

        $this->assertCount(10, $pekerja);
        $this->assertCount(10, $mandor);
        $this->assertSame('pekerja01@sibucara.test', $pekerja->first()->email);
        $this->assertSame('mandor01@sibucara.test', $mandor->first()->email);

        foreach ($pekerja->concat($mandor) as $user) {
            $this->assertSame('aktif', $user->status);
            $this->assertNotNull($user->email_verified_at);
            $this->assertTrue(Hash::check('12345678', $user->password));
            $this->assertFalse($user->keanggotaan()->exists());
        }

        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_can_be_run_again_without_creating_duplicate_accounts(): void
    {
        $this->seed(DummyWorkerMandorSeeder::class);
        $this->seed(DummyWorkerMandorSeeder::class);

        $this->assertDatabaseCount('users', 20);
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_refuses_to_seed_shared_credentials_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Dummy accounts must not be seeded in production.');

        $this->app->make(DummyWorkerMandorSeeder::class)->run();
    }
}
