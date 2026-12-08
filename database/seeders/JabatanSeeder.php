<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        Jabatan::insert(File::json(database_path('seeders/data/jabatan.json')));
    }
}
