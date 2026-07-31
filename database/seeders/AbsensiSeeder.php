<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\JadwalKuliah;
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $mahasiswaIds = Mahasiswa::pluck('id')->all();
        $jadwalIds    = JadwalKuliah::pluck('id')->all();

        if (empty($mahasiswaIds) || empty($jadwalIds)) {
            $this->command?->warn('Lewati AbsensiSeeder: jalankan MahasiswaSeeder & JadwalKuliahSeeder dahulu.');
            return;
        }

        // Status dibuat lebih condong ke 'Hadir' supaya data realistis
        // (mayoritas mahasiswa aktif hadir, sisanya izin/sakit/alpha).
        $statusPool = [
            'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir',
            'Izin', 'Sakit', 'Alpha',
        ];

        for ($i = 1; $i <= 50; $i++) {
            Absensi::create([
                'mahasiswa_id' => $faker->randomElement($mahasiswaIds),
                'jadwal_id'    => $faker->randomElement($jadwalIds),
                'tanggal'      => $faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
                'status'       => $faker->randomElement($statusPool),
            ]);
        }
    }
}
