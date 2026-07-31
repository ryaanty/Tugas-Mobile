<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HakAksesSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('hak_akses')->count() > 0) {
            return; // sudah pernah di-seed, hindari duplikasi
        }

        DB::table('hak_akses')->insert([

            [
                'nama_role' => 'admin',
                'role' => 'admin',
                'deskripsi' => 'Full akses sistem',
                'view' => true,
                'create' => true,
                'update' => true,
                'delete' => true,
                'manage_user' => true,
                'manage_mahasiswa' => true,
                'manage_dosen' => true,
                'manage_nilai' => true,
                'manage_kuliah' => true,
                'status' => 'Aktif',
            ],

            [
                'nama_role' => 'operator',
                'role' => 'operator',
                'deskripsi' => 'Mengelola data akademik',
                'view' => true,
                'create' => true,
                'update' => true,
                'delete' => false,
                'manage_user' => false,
                'manage_mahasiswa' => true,
                'manage_dosen' => true,
                'manage_nilai' => true,
                'manage_kuliah' => true,
                'status' => 'Aktif',
            ],

            [
                'nama_role' => 'dosen',
                'role' => 'dosen',
                'deskripsi' => 'Mengelola nilai dan kelas',
                'view' => true,
                'create' => false,
                'update' => true,
                'delete' => false,
                'manage_user' => false,
                'manage_mahasiswa' => false,
                'manage_dosen' => false,
                'manage_nilai' => true,
                'manage_kuliah' => true,
                'status' => 'Aktif',
            ],

            [
                'nama_role' => 'mahasiswa',
                'role' => 'mahasiswa',
                'deskripsi' => 'Melihat data & nilai sendiri',
                'view' => true,
                'create' => false,
                'update' => false,
                'delete' => false,
                'manage_user' => false,
                'manage_mahasiswa' => false,
                'manage_dosen' => false,
                'manage_nilai' => false,
                'manage_kuliah' => false,
                'status' => 'Aktif',
            ],

        ]);
    }
}