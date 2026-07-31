<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $prodiList = ['Informatika', 'Sistem Informasi', 'Teknik Komputer'];
        $fakultas  = 'Fakultas Teknik dan Ilmu Komputer';

        for ($i = 1; $i <= 20; $i++) {
            $nama = $faker->name();

            Dosen::firstOrCreate(
                ['nidn' => '00' . $faker->unique()->numerify('########')],
                [
                    'nama'     => $nama,
                    'email'    => 'dosen' . $i . '@kampus.ac.id',
                    'no_hp'    => $faker->numerify('08##########'),
                    'prodi'    => $faker->randomElement($prodiList),
                    'fakultas' => $fakultas,
                    'alamat'   => $faker->address(),
                    'status'   => $faker->randomElement(['Aktif', 'Aktif', 'Aktif', 'Aktif', 'Tidak Aktif']),
                ]
            );
        }
    }
}
