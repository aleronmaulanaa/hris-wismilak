<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DepartemenSeeder extends Seeder
{
    public function run(): void
    {
        Departemen::insert(File::json(database_path('seeders/data/departemen.json')));
    }
}
