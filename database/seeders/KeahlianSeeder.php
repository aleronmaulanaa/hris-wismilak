<?php

namespace Database\Seeders;

use App\Models\Keahlian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class KeahlianSeeder extends Seeder
{
    public function run(): void
    {
        Keahlian::insert(File::json(database_path('seeders/data/keahlian.json')));
    }
}
