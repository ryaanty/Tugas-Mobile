<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JadwalKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $mataKuliah = MataKuliah::pluck('nama_mk')->all();
        $dosen      = Dosen::pluck('nama')->all();

        if (empty($mataKuliah) || empty($dosen)) {
            $this->command?->warn('Lewati JadwalKuliahSeeder: jalankan MataKuliahSeeder & DosenSeeder dahulu.');
            return;
        }

        $hariList    = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $jamList     = [
            ['08:00', '10:00'],
            ['10:00', '12:00'],
            ['13:00', '15:00'],
            ['15:00', '17:00'],
        ];
        $ruanganList = ['A101', 'A102', 'A103', 'B201', 'B202', 'B203', 'Lab Komputer 1', 'Lab Komputer 2'];

        for ($i = 1; $i <= 30; $i++) {
            $jam = $faker->randomElement($jamList);

            JadwalKuliah::create([
                'hari'         => $faker->randomElement($hariList),
                'jam_mulai'    => $jam[0],
                'jam_selesai'  => $jam[1],
                'mata_kuliah'  => $faker->randomElement($mataKuliah),
                'dosen'        => $faker->randomElement($dosen),
                'ruangan'      => $faker->randomElement($ruanganList),
            ]);
        }
    }
}
