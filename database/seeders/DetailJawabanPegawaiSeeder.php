<?php

namespace Database\Seeders;

use App\Models\DetailJawabanPegawai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DetailJawabanPegawaiSeeder extends Seeder
{
    public function run(): void
    {
        DetailJawabanPegawai::insert(File::json(database_path('seeders/data/detail_jawaban_pegawai.json')));
    }
}
