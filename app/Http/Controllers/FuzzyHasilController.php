<?php

namespace App\Http\Controllers;

use App\Models\FuzzyHasil;
use App\Models\Mahasiswa;
use App\Services\FuzzyMamdaniService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class FuzzyHasilController extends Controller
{
    public function __construct(protected FuzzyMamdaniService $fuzzyService)
    {
    }

    /**
     * TAMPIL DAFTAR HASIL FUZZY
     * Menampilkan seluruh riwayat hasil perhitungan, terbaru di atas.
     */
    public function index()
    {
        $fuzzyHasil = FuzzyHasil::with('mahasiswa')
            ->latest()
            ->get();

        return view('fuzzy-hasil.index', compact('fuzzyHasil'));
    }

    /**
     * FORM PILIH MAHASISWA & METODE DEFUZIFIKASI YANG AKAN DIPROSES
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('fuzzy-hasil.create', compact('mahasiswa'));
    }

    /**
     * PROSES PERHITUNGAN FUZZY MAMDANI UNTUK SATU MAHASISWA & SIMPAN HASILNYA
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'metode'       => 'nullable|in:centroid,mom',
        ]);

        try {
            $hasil = $this->fuzzyService->simpanHasil(
                (int) $validated['mahasiswa_id'],
                $validated['metode'] ?? 'centroid'
            );

            return redirect()
                ->route('fuzzy-hasil.show', $hasil->id)
                ->with('success', 'Perhitungan fuzzy berhasil diproses.');
        } catch (Throwable $e) {
            Log::error('Gagal memproses fuzzy Mamdani: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal memproses perhitungan fuzzy. Silakan coba lagi.');
        }
    }

    /**
     * DETAIL SATU HASIL FUZZY (fuzifikasi, rule aktif, dan defuzifikasi)
     */
    public function show(FuzzyHasil $fuzzyHasil)
    {
        $fuzzyHasil->load('mahasiswa');

        return view('fuzzy-hasil.show', [
            'fuzzyHasil' => $fuzzyHasil,
        ]);
    }

    /**
     * HAPUS SATU RIWAYAT HASIL FUZZY
     */
    public function destroy(FuzzyHasil $fuzzyHasil)
    {
        try {
            $fuzzyHasil->delete();

            return redirect()
                ->route('fuzzy-hasil.index')
                ->with('success', 'Hasil fuzzy berhasil dihapus.');
        } catch (Throwable $e) {
            Log::error('Gagal menghapus hasil fuzzy: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus data.');
        }
    }

    /**
     * PROSES MASSAL: hitung & simpan hasil fuzzy untuk seluruh mahasiswa sekaligus.
     * Berguna bagi admin/operator saat evaluasi akhir semester.
     */
    public function prosesSemua(Request $request)
    {
        $metode = $request->input('metode', 'centroid');
        $berhasil = 0;
        $gagal = 0;

        foreach (Mahasiswa::all() as $mhs) {
            try {
                $this->fuzzyService->simpanHasil($mhs->id, $metode);
                $berhasil++;
            } catch (Throwable $e) {
                $gagal++;
                Log::error("Gagal memproses fuzzy untuk mahasiswa #{$mhs->id}: " . $e->getMessage());
            }
        }

        return redirect()
            ->route('fuzzy-hasil.index')
            ->with('success', "Proses selesai: {$berhasil} berhasil, {$gagal} gagal.");
    }
}
