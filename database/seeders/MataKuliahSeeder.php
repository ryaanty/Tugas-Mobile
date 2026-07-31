<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    /**
     * Daftar mata kuliah (kode, nama, sks, semester).
     * Total 26 baris agar berada dalam rentang 20-50 record yang diminta.
     */
    public function run(): void
    {
        $mataKuliah = [
            ['IF101', 'Algoritma dan Pemrograman Dasar', 3, 1],
            ['IF102', 'Logika Matematika', 2, 1],
            ['IF103', 'Kalkulus I', 3, 1],
            ['IF104', 'Pengantar Teknologi Informasi', 2, 1],
            ['IF105', 'Bahasa Inggris Teknik', 2, 1],
            ['IF201', 'Struktur Data', 3, 2],
            ['IF202', 'Pemrograman Berorientasi Objek', 3, 2],
            ['IF203', 'Matematika Diskrit', 3, 2],
            ['IF204', 'Sistem Digital', 3, 2],
            ['IF205', 'Kalkulus II', 3, 2],
            ['IF301', 'Basis Data', 3, 3],
            ['IF302', 'Pemrograman Web', 3, 3],
            ['IF303', 'Sistem Operasi', 3, 3],
            ['IF304', 'Arsitektur Komputer', 3, 3],
            ['IF305', 'Statistika dan Probabilitas', 3, 3],
            ['IF401', 'Rekayasa Perangkat Lunak', 3, 4],
            ['IF402', 'Jaringan Komputer', 3, 4],
            ['IF403', 'Pemrograman Mobile', 3, 4],
            ['IF404', 'Interaksi Manusia dan Komputer', 3, 4],
            ['IF405', 'Basis Data Lanjut', 3, 4],
            ['IF501', 'Kecerdasan Buatan', 3, 5],
            ['IF502', 'Sistem Informasi Manajemen', 3, 5],
            ['IF503', 'Keamanan Jaringan', 3, 5],
            ['IF504', 'Data Mining', 3, 5],
            ['IF601', 'Logika Fuzzy', 3, 6],
            ['IF602', 'Metodologi Penelitian', 2, 6],
        ];

        foreach ($mataKuliah as [$kode, $nama, $sks, $semester]) {
            MataKuliah::firstOrCreate(
                ['kode_mk' => $kode],
                [
                    'nama_mk'  => $nama,
                    'sks'      => $sks,
                    'semester' => $semester,
                ]
            );
        }
    }
}
