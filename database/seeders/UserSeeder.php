<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Membuat user login untuk sebagian data mahasiswa & dosen yang sudah
     * di-seed (dicocokkan lewat email), plus beberapa akun operator.
     * Semua password: "12345678".
     */
    public function run(): void
    {
        // 20 akun mahasiswa pertama
        foreach (Mahasiswa::orderBy('id')->take(20)->get() as $mhs) {
            User::firstOrCreate(
                ['email' => $mhs->email],
                [
                    'name'     => $mhs->nama,
                    'password' => Hash::make('12345678'),
                    'role'     => 'mahasiswa',
                ]
            );
        }

        // 8 akun dosen pertama
        foreach (Dosen::orderBy('id')->take(8)->get() as $dsn) {
            User::firstOrCreate(
                ['email' => $dsn->email],
                [
                    'name'     => $dsn->nama,
                    'password' => Hash::make('12345678'),
                    'role'     => 'dosen',
                ]
            );
        }

        // Beberapa akun operator
        foreach (range(1, 3) as $i) {
            User::firstOrCreate(
                ['email' => "operator{$i}@kampus.ac.id"],
                [
                    'name'     => "Operator Akademik {$i}",
                    'password' => Hash::make('12345678'),
                    'role'     => 'operator',
                ]
            );
        }
    }
}
