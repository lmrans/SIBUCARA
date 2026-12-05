<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DummyWorkerMandorSeeder extends Seeder
{
    private const ACCOUNT_COUNT = 10;

    private const PASSWORD = '12345678';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Dummy accounts must not be seeded in production.');
        }

        DB::transaction(function (): void {
            $this->seedAccounts('pekerja', 'Pekerja');
            $this->seedAccounts('mandor', 'Mandor');
        });
    }

    private function seedAccounts(string $role, string $label): void
    {
        for ($number = 1; $number <= self::ACCOUNT_COUNT; $number++) {
            $identifier = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $username = strtolower($label).$identifier;
            $email = $username.'@sibucara.test';

            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $label.' Dummy '.$identifier,
                    'username' => $username,
                    'role' => $role,
                    'status' => 'aktif',
                    'email_verified_at' => now(),
                    'password' => self::PASSWORD,
                ]
            );

            if ($user->keanggotaan()->exists()) {
                throw new RuntimeException('Dummy account '.$email.' is already registered to a farm.');
            }
        }
    }
}
