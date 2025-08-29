<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
   public function run(): void
{
    User::updateOrCreate(
        ['email' => 'admin@smp9pgri.test'],
        ['name' => 'Admin Utama', 'password' => Hash::make('password'), 'role' => 'admin']
    );

    User::updateOrCreate(
        ['email' => 'guru@smp9pgri.test'],
        ['name' => 'Guru Satu', 'password' => Hash::make('password'), 'role' => 'guru']
    );

    User::updateOrCreate(
        ['email' => 'murid@smp9pgri.test'],
        ['name' => 'Murid Satu', 'password' => Hash::make('password'), 'role' => 'murid']
    );

    $this->call([
        GuruSeeder::class,
    ]);
}
}
