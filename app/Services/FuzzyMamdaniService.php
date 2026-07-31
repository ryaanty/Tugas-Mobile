<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\FuzzyHasil;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;

/**
 * FuzzyMamdaniService
 * ---------------------------------------------------------------------
 * Implementasi Fuzzy Inference System metode Mamdani untuk menentukan
 * status/predikat kelulusan mahasiswa berdasarkan 2 variabel input:
 *
 *   1. Kehadiran (persentase, 0 - 100)  -> diambil dari tabel absensi
 *   2. Nilai     (rata-rata, 0 - 100)   -> diambil dari tabel nilais
 *
 * Alur:  Fuzzifikasi -> Inferensi (rule base, min-max) -> Defuzifikasi
 * (Centroid / Mean of Maximum).
 * ---------------------------------------------------------------------
 */
class FuzzyMamdaniService
{
    /** Batas bawah & atas domain (semua variabel memakai skala 0-100) */
    private const DOMAIN_MIN = 0;
    private const DOMAIN_MAX = 100;

    /** Resolusi pencuplikan domain saat inferensi/defuzifikasi */
    private const DOMAIN_STEP = 1;

    /**
     * Definisi rule base Mamdani (9 aturan hasil kombinasi 3x3).
     * Format: [kehadiran, nilai] => label_output
     *
     * @return array<int, array{kehadiran:string, nilai:string, output:string}>
     */
    private function rules(): array
    {
        return [
            ['kehadiran' => 'rendah', 'nilai' => 'rendah', 'output' => 'kurang'],
            ['kehadiran' => 'rendah', 'nilai' => 'sedang', 'output' => 'kurang'],
            ['kehadiran' => 'rendah', 'nilai' => 'tinggi', 'output' => 'cukup'],
            ['kehadiran' => 'sedang', 'nilai' => 'rendah', 'output' => 'kurang'],
            ['kehadiran' => 'sedang', 'nilai' => 'sedang', 'output' => 'cukup'],
            ['kehadiran' => 'sedang', 'nilai' => 'tinggi', 'output' => 'baik'],
            ['kehadiran' => 'tinggi', 'nilai' => 'rendah', 'output' => 'cukup'],
            ['kehadiran' => 'tinggi', 'nilai' => 'sedang', 'output' => 'baik'],
            ['kehadiran' => 'tinggi', 'nilai' => 'tinggi', 'output' => 'sangat_baik'],
        ];
    }

    // =====================================================================
    // 1) FUZIFIKASI
    // =====================================================================

    /**
     * Fungsi keanggotaan segitiga (triangular membership function).
     */
    private function trimf(float $x, float $a, float $b, float $c): float
    {
        if ($x <= $a || $x >= $c) {
            return 0.0;
        }
        if ($x == $b) {
            return 1.0;
        }
        if ($x < $b) {
            return ($x - $a) / ($b - $a);
        }

        return ($c - $x) / ($c - $b);
    }

    /**
     * Fungsi keanggotaan trapesium (trapezoidal membership function).
     */
    private function trapmf(float $x, float $a, float $b, float $c, float $d): float
    {
        if ($x <= $a || $x >= $d) {
            return 0.0;
        }
        if ($x >= $b && $x <= $c) {
            return 1.0;
        }
        if ($x < $b) {
            return ($x - $a) / ($b - $a);
        }

        return ($d - $x) / ($d - $c);
    }

    /**
     * Fuzifikasi variabel Kehadiran menjadi 3 himpunan: rendah, sedang, tinggi.
     */
    public function fuzifikasiKehadiran(float $x): array
    {
        return [
            'rendah' => $this->trapmf($x, 0, 0, 40, 60),
            'sedang' => $this->trimf($x, 40, 60, 80),
            'tinggi' => $this->trapmf($x, 60, 80, 100, 100),
        ];
    }

    /**
     * Fuzifikasi variabel Nilai menjadi 3 himpunan: rendah, sedang, tinggi.
     */
    public function fuzifikasiNilai(float $x): array
    {
        return [
            'rendah' => $this->trapmf($x, 0, 0, 40, 60),
            'sedang' => $this->trimf($x, 40, 60, 80),
            'tinggi' => $this->trapmf($x, 60, 80, 100, 100),
        ];
    }

    /**
     * Fungsi keanggotaan himpunan output (variabel Predikat/Kelulusan).
     */
    private function membershipOutput(string $label, float $z): float
    {
        return match ($label) {
            'kurang'      => $this->trapmf($z, 0, 0, 30, 50),
            'cukup'       => $this->trimf($z, 30, 50, 70),
            'baik'        => $this->trimf($z, 50, 70, 90),
            'sangat_baik' => $this->trapmf($z, 70, 90, 100, 100),
            default       => 0.0,
        };
    }

    // =====================================================================
    // 2) INFERENSI (RULE BASE)
    // =====================================================================

    /**
     * Melakukan inferensi Mamdani: menerapkan operator AND (min) pada setiap
     * rule, lalu implikasi (min-clipping) dan agregasi (max) ke satu
     * himpunan fuzzy output gabungan yang dicuplik pada domain 0-100.
     *
     * @return array{
     *   agregasi: array<int,array{z:float,mu:float}>,
     *   rule_aktif: array<int,array{rule:string,alpha:float,output:string}>
     * }
     */
    public function inferensi(array $kehadiranFuzzy, array $nilaiFuzzy): array
    {
        $ruleAktif = [];

        // Hitung derajat keaktifan (alpha predikat) tiap rule menggunakan operator AND (MIN)
        $alphaPerOutput = [
            'kurang'      => 0.0,
            'cukup'       => 0.0,
            'baik'        => 0.0,
            'sangat_baik' => 0.0,
        ];

        foreach ($this->rules() as $rule) {
            $alpha = min(
                $kehadiranFuzzy[$rule['kehadiran']],
                $nilaiFuzzy[$rule['nilai']]
            );

            if ($alpha > 0) {
                $ruleAktif[] = [
                    'rule'   => "IF Kehadiran={$rule['kehadiran']} AND Nilai={$rule['nilai']} THEN Predikat={$rule['output']}",
                    'alpha'  => round($alpha, 4),
                    'output' => $rule['output'],
                ];
            }

            // Agregasi antar rule dengan output sama menggunakan operator OR (MAX)
            $alphaPerOutput[$rule['output']] = max($alphaPerOutput[$rule['output']], $alpha);
        }

        // Implikasi (min-clipping) tiap himpunan output lalu agregasi (max) ke satu kurva
        $agregasi = [];
        for ($z = self::DOMAIN_MIN; $z <= self::DOMAIN_MAX; $z += self::DOMAIN_STEP) {
            $mu = 0.0;

            foreach ($alphaPerOutput as $label => $alpha) {
                if ($alpha <= 0) {
                    continue;
                }

                $clipped = min($alpha, $this->membershipOutput($label, $z));
                $mu = max($mu, $clipped);
            }

            $agregasi[] = ['z' => (float) $z, 'mu' => $mu];
        }

        return [
            'agregasi'   => $agregasi,
            'rule_aktif' => $ruleAktif,
        ];
    }

    // =====================================================================
    // 3) DEFUZIFIKASI
    // =====================================================================

    /**
     * Defuzifikasi metode Centroid (titik pusat massa kurva agregasi).
     * z* = Σ(z * μ(z)) / Σ(μ(z))
     */
    public function defuzifikasiCentroid(array $agregasi): float
    {
        $numerator = 0.0;
        $denominator = 0.0;

        foreach ($agregasi as $point) {
            $numerator   += $point['z'] * $point['mu'];
            $denominator += $point['mu'];
        }

        if ($denominator == 0.0) {
            return 0.0;
        }

        return round($numerator / $denominator, 2);
    }

    /**
     * Defuzifikasi metode Mean of Maximum (MOM): rata-rata dari titik-titik z
     * yang memiliki derajat keanggotaan tertinggi pada kurva agregasi.
     */
    public function defuzifikasiMeanOfMaximum(array $agregasi): float
    {
        $maxMu = 0.0;
        foreach ($agregasi as $point) {
            $maxMu = max($maxMu, $point['mu']);
        }

        if ($maxMu == 0.0) {
            return 0.0;
        }

        $zMaksimum = array_map(
            fn ($point) => $point['z'],
            array_filter($agregasi, fn ($point) => $point['mu'] == $maxMu)
        );

        return round(array_sum($zMaksimum) / count($zMaksimum), 2);
    }

    // =====================================================================
    // ORKESTRASI
    // =====================================================================

    /**
     * Menentukan label status/predikat kelulusan dari nilai crisp hasil defuzifikasi.
     */
    public function tentukanStatus(float $crisp): string
    {
        return match (true) {
            $crisp >= 80 => 'Sangat Baik',
            $crisp >= 65 => 'Baik',
            $crisp >= 50 => 'Cukup',
            default      => 'Kurang',
        };
    }

    /**
     * Menjalankan seluruh proses FIS Mamdani untuk sepasang input
     * (kehadiran, nilai) dan mengembalikan detail lengkap perhitungan.
     *
     * @param  float  $kehadiran  Persentase kehadiran (0-100)
     * @param  float  $nilai      Rata-rata nilai (0-100)
     * @param  string $metode     'centroid' (default) atau 'mom'
     */
    public function hitung(float $kehadiran, float $nilai, string $metode = 'centroid'): array
    {
        // Batasi input agar tetap berada pada domain 0-100
        $kehadiran = max(self::DOMAIN_MIN, min(self::DOMAIN_MAX, $kehadiran));
        $nilai     = max(self::DOMAIN_MIN, min(self::DOMAIN_MAX, $nilai));

        // 1) Fuzifikasi
        $kehadiranFuzzy = $this->fuzifikasiKehadiran($kehadiran);
        $nilaiFuzzy     = $this->fuzifikasiNilai($nilai);

        // 2) Inferensi (rule base, min-max)
        $hasilInferensi = $this->inferensi($kehadiranFuzzy, $nilaiFuzzy);

        // 3) Defuzifikasi
        $centroid = $this->defuzifikasiCentroid($hasilInferensi['agregasi']);
        $mom      = $this->defuzifikasiMeanOfMaximum($hasilInferensi['agregasi']);

        $crisp = $metode === 'mom' ? $mom : $centroid;

        return [
            'input' => [
                'kehadiran' => $kehadiran,
                'nilai'     => $nilai,
            ],
            'fuzifikasi' => [
                'kehadiran' => $kehadiranFuzzy,
                'nilai'     => $nilaiFuzzy,
            ],
            'rule_aktif'   => $hasilInferensi['rule_aktif'],
            'defuzifikasi' => [
                'centroid'          => $centroid,
                'mean_of_maximum'   => $mom,
                'metode_digunakan'  => $metode,
            ],
            'hasil_akhir' => $crisp,
            'status'      => $this->tentukanStatus($crisp),
        ];
    }

    /**
     * Mengambil kriteria input (kehadiran & nilai) seorang mahasiswa langsung
     * dari database (tabel absensi & nilais), lalu menjalankan hitung().
     */
    public function hitungUntukMahasiswa(int $mahasiswaId, string $metode = 'centroid'): array
    {
        $persentaseKehadiran = $this->hitungPersentaseKehadiran($mahasiswaId);
        $rataRataNilai       = $this->hitungRataRataNilai($mahasiswaId);

        $hasil = $this->hitung($persentaseKehadiran, $rataRataNilai, $metode);
        $hasil['mahasiswa_id'] = $mahasiswaId;

        return $hasil;
    }

    /**
     * Menghitung persentase kehadiran mahasiswa dari tabel absensi
     * (jumlah 'Hadir' dibagi total pertemuan yang tercatat).
     */
    public function hitungPersentaseKehadiran(int $mahasiswaId): float
    {
        $totalPertemuan = Absensi::where('mahasiswa_id', $mahasiswaId)->count();

        if ($totalPertemuan === 0) {
            return 0.0;
        }

        $totalHadir = Absensi::where('mahasiswa_id', $mahasiswaId)
            ->where('status', 'Hadir')
            ->count();

        return round(($totalHadir / $totalPertemuan) * 100, 2);
    }

    /**
     * Menghitung rata-rata nilai_akhir mahasiswa dari seluruh mata kuliah
     * yang sudah dinilai.
     */
    public function hitungRataRataNilai(int $mahasiswaId): float
    {
        $rataRata = Nilai::where('mahasiswa_id', $mahasiswaId)
            ->whereNotNull('nilai_akhir')
            ->avg('nilai_akhir');

        return $rataRata ? round((float) $rataRata, 2) : 0.0;
    }

    /**
     * Menghitung sekaligus menyimpan (create) hasil fuzzy untuk satu mahasiswa
     * ke tabel fuzzy_hasils. Dibungkus transaksi agar konsisten.
     */
    public function simpanHasil(int $mahasiswaId, string $metode = 'centroid'): FuzzyHasil
    {
        $hasil = $this->hitungUntukMahasiswa($mahasiswaId, $metode);

        return DB::transaction(function () use ($mahasiswaId, $hasil) {
            return FuzzyHasil::create([
                'mahasiswa_id'         => $mahasiswaId,
                'persentase_kehadiran' => $hasil['input']['kehadiran'],
                'rata_rata_nilai'      => $hasil['input']['nilai'],
                'kriteria_input'       => [
                    'fuzifikasi'   => $hasil['fuzifikasi'],
                    'rule_aktif'   => $hasil['rule_aktif'],
                    'defuzifikasi' => $hasil['defuzifikasi'],
                ],
                'hasil_fuzzy'      => $hasil['hasil_akhir'],
                'status_kelulusan' => $hasil['status'],
                'rekomendasi'      => $this->buatRekomendasi($hasil['status']),
            ]);
        });
    }

    /**
     * Menyusun kalimat rekomendasi singkat berdasarkan status akhir.
     */
    private function buatRekomendasi(string $status): string
    {
        return match ($status) {
            'Sangat Baik' => 'Pertahankan performa kehadiran dan nilai, mahasiswa direkomendasikan untuk program unggulan/beasiswa.',
            'Baik'        => 'Performa baik, disarankan tetap menjaga konsistensi kehadiran dan belajar.',
            'Cukup'       => 'Perlu peningkatan pada kehadiran dan/atau nilai agar hasil belajar lebih optimal.',
            default       => 'Berisiko, disarankan mendapat bimbingan akademik/konseling dari dosen wali.',
        };
    }
}
