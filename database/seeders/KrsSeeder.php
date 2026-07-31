<?php

namespace Database\Seeders;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $mahasiswaIds = Mahasiswa::pluck('id')->all();
        $mataKuliah   = MataKuliah::all(['nama_mk', 'sks']);

        if (empty($mahasiswaIds) || $mataKuliah->isEmpty()) {
            $this->command?->warn('Lewati KrsSeeder: jalankan MahasiswaSeeder & MataKuliahSeeder dahulu.');
            return;
        }

        $semesterList    = ['1', '2', '3', '4', '5', '6', '7', '8'];
        $tahunAjaranList = ['2024/2025', '2025/2026'];

        for ($i = 1; $i <= 50; $i++) {
            $mk = $mataKuliah->random();

            Krs::create([
                'mahasiswa_id' => $faker->randomElement($mahasiswaIds),
                'mata_kuliah'  => $mk->nama_mk,
                'sks'          => $mk->sks,
                'semester'     => $faker->randomElement($semesterList),
                'tahun_ajaran' => $faker->randomElement($tahunAjaranList),
            ]);
        }
    }
}
