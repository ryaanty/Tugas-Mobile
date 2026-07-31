<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Services\FuzzyMamdaniService;
use Illuminate\Database\Seeder;
use Throwable;

class FuzzyHasilSeeder extends Seeder
{
    /**
     * Menjalankan perhitungan fuzzy Mamdani untuk 30 mahasiswa pertama
     * (memakai data absensi & nilai yang sudah di-seed sebelumnya).
     */
    public function run(): void
    {
        $service = app(FuzzyMamdaniService::class);

        $mahasiswa = Mahasiswa::orderBy('id')->take(30)->get();

        if ($mahasiswa->isEmpty()) {
            $this->command?->warn('Lewati FuzzyHasilSeeder: belum ada data mahasiswa.');
            return;
        }

        foreach ($mahasiswa as $mhs) {
            try {
                $service->simpanHasil($mhs->id, 'centroid');
            } catch (Throwable $e) {
                $this->command?->warn("Gagal memproses fuzzy untuk mahasiswa #{$mhs->id}: {$e->getMessage()}");
            }
        }
    }
}
