<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $prodiList  = ['Informatika', 'Sistem Informasi', 'Teknik Komputer'];
        $agamaList  = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $kelasList  = ['A', 'B', 'C'];
        $angkatan   = ['2021', '2022', '2023', '2024'];

        for ($i = 1; $i <= 40; $i++) {
            $tahun = $faker->randomElement($angkatan);
            $nim   = $tahun . str_pad($i, 4, '0', STR_PAD_LEFT);

            Mahasiswa::firstOrCreate(
                ['nim' => $nim],
                [
                    'nama'             => $faker->name(),
                    'tempat_lahir'     => $faker->city(),
                    'tanggal_lahir'    => $faker->dateTimeBetween('-24 years', '-18 years')->format('Y-m-d'),
                    'jenis_kelamin'    => $faker->randomElement(['Laki-laki', 'Perempuan']),
                    'agama'            => $faker->randomElement($agamaList),
                    'alamat'           => $faker->address(),
                    'no_hp'            => $faker->numerify('08##########'),
                    'email'            => 'mahasiswa' . $i . '@kampus.ac.id',
                    'prodi'            => $faker->randomElement($prodiList),
                    'fakultas'         => 'Fakultas Teknik dan Ilmu Komputer',
                    'angkatan'         => $tahun,
                    'semester'         => (string) random_int(1, 8),
                    'kelas'            => $faker->randomElement($kelasList),
                    'status_mahasiswa' => $faker->randomElement(['Aktif', 'Aktif', 'Aktif', 'Aktif', 'Cuti', 'Lulus']),
                ]
            );
        }
    }
}
