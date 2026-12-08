<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        Pegawai::insert(File::json(database_path('seeders/data/pegawai.json')));
    }
}
