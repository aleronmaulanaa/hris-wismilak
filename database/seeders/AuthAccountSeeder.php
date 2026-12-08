<?php

namespace Database\Seeders;

use App\Models\AuthAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AuthAccountSeeder extends Seeder
{
    /**
     * Data soal menulis password plaintext; yang disimpan ke kolom password selalu hash bcrypt.
     */
    public function run(): void
    {
        $accounts = collect(File::json(database_path('seeders/data/auth.json')))
            ->map(fn (array $account): array => [
                'id' => $account['id'],
                'pegawaiid' => $account['pegawaiid'],
                'password' => Hash::make($account['password_plain']),
                'username' => $account['username'],
                'active' => $account['active'],
            ])
            ->all();

        AuthAccount::insert($accounts);
    }
}
