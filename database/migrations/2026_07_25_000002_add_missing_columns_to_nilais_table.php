<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom yang belum ada di tabel nilais (aman untuk data lama,
     * memakai pengecekan hasColumn agar tidak error jika sebagian sudah ada).
     */
    public function up(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            if (!Schema::hasColumn('nilais', 'tugas')) {
                $table->decimal('tugas', 5, 2)->nullable()->after('mata_kuliah');
            }
            if (!Schema::hasColumn('nilais', 'uts')) {
                $table->decimal('uts', 5, 2)->nullable()->after('tugas');
            }
            if (!Schema::hasColumn('nilais', 'uas')) {
                $table->decimal('uas', 5, 2)->nullable()->after('uts');
            }
            if (!Schema::hasColumn('nilais', 'nilai_akhir')) {
                $table->decimal('nilai_akhir', 5, 2)->nullable()->after('uas');
            }
            if (!Schema::hasColumn('nilais', 'grade')) {
                $table->string('grade', 2)->nullable()->after('nilai_akhir');
            }
        });
    }

    /**
     * Rollback: hapus kolom yang ditambahkan (hanya jika ada).
     */
    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            foreach (['tugas', 'uts', 'uas', 'nilai_akhir', 'grade'] as $column) {
                if (Schema::hasColumn('nilais', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
