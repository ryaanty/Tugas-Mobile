<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Urutan penting karena beberapa seeder bergantung pada data
     * dari seeder sebelumnya (mis. Absensi butuh Mahasiswa & JadwalKuliah).
     */
    public function run(): void
    {
        // Pastikan minimal ada 1 admin untuk login pertama kali
        // Password default: 12345678 (bisa diganti sesuai kebutuhan Anda)
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('12345678'),
                'role'     => 'admin',
            ]
        );

        $this->call([
            HakAksesSeeder::class,   // master: role & hak akses
            MataKuliahSeeder::class, // master: 26 mata kuliah
            DosenSeeder::class,      // master: 20 dosen
            MahasiswaSeeder::class,  // master: 40 mahasiswa
            JadwalKuliahSeeder::class, // transaksi: 30 jadwal
            KrsSeeder::class,        // transaksi: 50 KRS
            AbsensiSeeder::class,    // transaksi: 50 absensi
            NilaiSeeder::class,      // transaksi: 40 nilai
            UserSeeder::class,       // akun login mahasiswa/dosen/operator
            FuzzyHasilSeeder::class, // hasil analisis fuzzy untuk 30 mahasiswa
        ]);
    }
}
