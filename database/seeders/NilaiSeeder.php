<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $mahasiswaIds = Mahasiswa::pluck('id')->all();
        $mataKuliah   = MataKuliah::pluck('nama_mk')->all();

        if (empty($mahasiswaIds) || empty($mataKuliah)) {
            $this->command?->warn('Lewati NilaiSeeder: jalankan MahasiswaSeeder & MataKuliahSeeder dahulu.');
            return;
        }

        for ($i = 1; $i <= 40; $i++) {
            $tugas = $faker->numberBetween(60, 100);
            $uts   = $faker->numberBetween(55, 100);
            $uas   = $faker->numberBetween(55, 100);

            // Bobot sama dengan NilaiController: Tugas 30%, UTS 30%, UAS 40%
            $nilaiAkhir = round(($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4), 2);
            $grade      = $this->grade($nilaiAkhir);

            Nilai::create([
                'mahasiswa_id' => $faker->randomElement($mahasiswaIds),
                'mata_kuliah'  => $faker->randomElement($mataKuliah),
                'tugas'        => $tugas,
                'uts'          => $uts,
                'uas'          => $uas,
                'nilai_akhir'  => $nilaiAkhir,
                'grade'        => $grade,
            ]);
        }
    }

    private function grade(float $nilaiAkhir): string
    {
        if ($nilaiAkhir >= 85) return 'A';
        if ($nilaiAkhir >= 70) return 'B';
        if ($nilaiAkhir >= 60) return 'C';
        if ($nilaiAkhir >= 50) return 'D';
        return 'E';
    }
}
