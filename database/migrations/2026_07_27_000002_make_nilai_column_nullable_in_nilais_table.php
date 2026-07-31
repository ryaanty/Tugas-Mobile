<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom 'nilai' adalah kolom lama (dari migrasi awal) yang sudah tidak
     * dipakai lagi (digantikan oleh tugas/uts/uas/nilai_akhir/grade), tapi
     * masih NOT NULL tanpa default sehingga bikin INSERT baru gagal.
     * Migrasi ini membuatnya nullable memakai raw SQL (tidak perlu
     * doctrine/dbal seperti method ->change()).
     */
    public function up(): void
    {
        if (Schema::hasColumn('nilais', 'nilai')) {
            DB::statement('ALTER TABLE `nilais` MODIFY `nilai` INT NULL');
        }
    }

    public function down(): void
    {
        // Tidak perlu dikembalikan ke NOT NULL karena kolom ini memang sudah usang.
    }
};
