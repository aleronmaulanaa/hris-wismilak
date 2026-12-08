<?php

namespace Database\Seeders;

use App\Models\AuthAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun uji non-Manager (asumsi A5) untuk membuktikan respons 403 di org chart.
 * Sengaja tidak dipanggil DatabaseSeeder agar data soal tetap murni.
 */
class DemoUserSeeder extends Seeder
{
    private const USERNAME = 'Dani';

    private const PEGAWAI_ID = 6;

    private const PASSWORD = '123456';

    public function run(): void
    {
        AuthAccount::updateOrCreate(
            ['username' => self::USERNAME],
            [
                'pegawaiid' => self::PEGAWAI_ID,
                'password' => Hash::make(self::PASSWORD),
                'active' => AuthAccount::STATUS_ACTIVE,
            ],
        );
    }
}
