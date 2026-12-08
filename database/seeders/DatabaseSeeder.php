<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Urutan mengikuti foreign key: tabel induk diisi sebelum tabel yang mereferensikannya.
     */
    public function run(): void
    {
        $this->call([
            DepartemenSeeder::class,
            JabatanSeeder::class,
            KeahlianSeeder::class,
            PegawaiSeeder::class,
            AuthAccountSeeder::class,
            QuestionSeeder::class,
            AnswerSeeder::class,
            JawabanPegawaiSeeder::class,
            DetailJawabanPegawaiSeeder::class,
        ]);
    }
}
