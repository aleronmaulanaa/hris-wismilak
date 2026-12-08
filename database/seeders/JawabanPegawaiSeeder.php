<?php

namespace Database\Seeders;

use App\Models\JawabanPegawai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class JawabanPegawaiSeeder extends Seeder
{
    public function run(): void
    {
        JawabanPegawai::insert(File::json(database_path('seeders/data/jawaban_pegawai.json')));
    }
}
