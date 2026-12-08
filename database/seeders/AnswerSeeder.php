<?php

namespace Database\Seeders;

use App\Models\Answer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class AnswerSeeder extends Seeder
{
    public function run(): void
    {
        Answer::insert(File::json(database_path('seeders/data/answer.json')));
    }
}
