<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom yang dipakai HakAksesController & HakAksesSeeder
     * (role, view, create, update, delete, manage_user, manage_mahasiswa,
     * manage_dosen, manage_nilai, manage_kuliah, status) tapi belum ada
     * di migrasi awal. Aman untuk data lama (hanya menambah kolom).
     */
    public function up(): void
    {
        Schema::table('hak_akses', function (Blueprint $table) {
            if (!Schema::hasColumn('hak_akses', 'role')) {
                $table->string('role')->nullable()->after('nama_role');
            }
            if (!Schema::hasColumn('hak_akses', 'view')) {
                $table->boolean('view')->default(false)->after('deskripsi');
            }
            if (!Schema::hasColumn('hak_akses', 'create')) {
                $table->boolean('create')->default(false)->after('view');
            }
            if (!Schema::hasColumn('hak_akses', 'update')) {
                $table->boolean('update')->default(false)->after('create');
            }
            if (!Schema::hasColumn('hak_akses', 'delete')) {
                $table->boolean('delete')->default(false)->after('update');
            }
            if (!Schema::hasColumn('hak_akses', 'manage_user')) {
                $table->boolean('manage_user')->default(false)->after('delete');
            }
            if (!Schema::hasColumn('hak_akses', 'manage_mahasiswa')) {
                $table->boolean('manage_mahasiswa')->default(false)->after('manage_user');
            }
            if (!Schema::hasColumn('hak_akses', 'manage_dosen')) {
                $table->boolean('manage_dosen')->default(false)->after('manage_mahasiswa');
            }
            if (!Schema::hasColumn('hak_akses', 'manage_nilai')) {
                $table->boolean('manage_nilai')->default(false)->after('manage_dosen');
            }
            if (!Schema::hasColumn('hak_akses', 'manage_kuliah')) {
                $table->boolean('manage_kuliah')->default(false)->after('manage_nilai');
            }
            if (!Schema::hasColumn('hak_akses', 'status')) {
                $table->string('status')->default('Aktif')->after('manage_kuliah');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hak_akses', function (Blueprint $table) {
            foreach ([
                'role', 'view', 'create', 'update', 'delete', 'manage_user',
                'manage_mahasiswa', 'manage_dosen', 'manage_nilai', 'manage_kuliah', 'status',
            ] as $column) {
                if (Schema::hasColumn('hak_akses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
