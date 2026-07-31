<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('fuzzy_hasils', function (Blueprint $table) {
            $table->id();

            // Relasi ke mahasiswa yang dievaluasi
            $table->foreignId('mahasiswa_id')
                  ->constrained('mahasiswas')
                  ->onDelete('cascade');

            // ================= INPUT (KRITERIA) =================
            // Persentase kehadiran (0 - 100), diambil/dirata-rata dari tabel absensi
            $table->decimal('persentase_kehadiran', 5, 2);

            // Rata-rata nilai akhir (0 - 100), diambil/dirata-rata dari tabel nilais
            $table->decimal('rata_rata_nilai', 5, 2);

            // ================= PROSES FUZZY =================
            // Snapshot derajat keanggotaan tiap variabel linguistik (untuk audit/debug)
            $table->json('kriteria_input')->nullable();

            // ================= OUTPUT (HASIL) =================
            // Nilai crisp hasil defuzifikasi (0 - 100)
            $table->decimal('hasil_fuzzy', 5, 2);

            // Kategori akhir, contoh: Sangat Baik, Baik, Cukup, Kurang
            $table->string('status_kelulusan');

            // Catatan/rekomendasi tambahan (opsional)
            $table->text('rekomendasi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuzzy_hasils');
    }
};
