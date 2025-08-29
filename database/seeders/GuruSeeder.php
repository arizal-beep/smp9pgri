<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        Guru::factory()->count(16)->create();
    }
}
