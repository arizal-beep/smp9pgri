<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuruFactory extends Factory
{
    public function definition(): array
    {
        $jk = $this->faker->randomElement(['L','P']);

        // daftar file yang BENAR-BENAR ada di storage/app/public/guru
        $fotoFiles = [
            'guru/admin.jpg',
            'guru/guru.jpg',
            'guru/indonesia.jpg',
            'guru/ipa.jpg',
            'guru/ips.jpg',
            'guru/it.jpg',
            'guru/kepala.jpg',
            'guru/kesiswaan.jpg',
            'guru/kurikulum.jpg',
            'guru/pai.jpg',
            'guru/pjok.jpg',
            'guru/pkn.jpg',
            'guru/pramuka.jpg',
            'guru/seni.jpg',
        // tambah kalau ada
    ];
        return [
            'nomor_induk'   => 'G' . str_pad($this->faker->unique()->numberBetween(1,999), 3, '0', STR_PAD_LEFT),
            'nama'          => $this->faker->name($jk === 'L' ? 'male' : 'female'),
            'jabatan' => $this->faker->randomElement(['Guru Matematika', 'Guru IPA', 'Guru IPS', 'Guru Bahasa']),
            'tanggal_lahir' => $this->faker->date(),
            'jenis_kelamin' => $jk,
            'alamat'        => $this->faker->address(),
            'no_hp'         => $this->faker->phoneNumber(),
            'foto'          => null, // nanti bisa diupload; biarkan null dulu
        ];
    }
}
