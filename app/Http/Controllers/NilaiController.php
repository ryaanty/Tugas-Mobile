<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class NilaiController extends Controller
{
    /**
     * TAMPIL DATA NILAI
     */
    public function index()
    {
        $nilai = Nilai::with('mahasiswa')->latest()->get();

        return view('nilai.index', compact('nilai'));
    }

    /**
     * FORM TAMBAH NILAI
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('nilai.create-nilai', compact('mahasiswa'));
    }

    /**
     * Aturan validasi (dipakai oleh store & update).
     */
    private function rules(): array
    {
        return [
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah'  => 'required|string|max:255',
            'tugas'        => 'required|numeric|min:0|max:100',
            'uts'          => 'required|numeric|min:0|max:100',
            'uas'          => 'required|numeric|min:0|max:100',
        ];
    }

    /**
     * SIMPAN DATA NILAI, sekaligus menghitung nilai_akhir & grade otomatis.
     * Bobot: Tugas 30%, UTS 30%, UAS 40%.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        try {
            $nilaiAkhir = $this->hitungNilaiAkhir(
                $validated['tugas'],
                $validated['uts'],
                $validated['uas']
            );

            Nilai::create([
                'mahasiswa_id' => $validated['mahasiswa_id'],
                'mata_kuliah'  => $validated['mata_kuliah'],
                'tugas'        => $validated['tugas'],
                'uts'          => $validated['uts'],
                'uas'          => $validated['uas'],
                'nilai_akhir'  => $nilaiAkhir,
                'grade'        => $this->grade($nilaiAkhir),
            ]);

            return redirect()->route('nilai')
                ->with('success', 'Nilai berhasil ditambahkan');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan nilai: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan nilai. Silakan coba lagi.');
        }
    }

    /**
     * FORM EDIT NILAI
     */
    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('nilai.edit-nilai', compact('nilai', 'mahasiswa'));
    }

    /**
     * UPDATE DATA NILAI (nilai_akhir & grade dihitung ulang otomatis)
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->rules());

        try {
            $nilai = Nilai::findOrFail($id);

            $nilaiAkhir = $this->hitungNilaiAkhir(
                $validated['tugas'],
                $validated['uts'],
                $validated['uas']
            );

            $nilai->update([
                'mahasiswa_id' => $validated['mahasiswa_id'],
                'mata_kuliah'  => $validated['mata_kuliah'],
                'tugas'        => $validated['tugas'],
                'uts'          => $validated['uts'],
                'uas'          => $validated['uas'],
                'nilai_akhir'  => $nilaiAkhir,
                'grade'        => $this->grade($nilaiAkhir),
            ]);

            return redirect()->route('nilai')
                ->with('success', 'Nilai berhasil diupdate');
        } catch (Throwable $e) {
            Log::error('Gagal mengupdate nilai: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate nilai. Silakan coba lagi.');
        }
    }

    /**
     * HAPUS DATA NILAI
     */
    public function destroy($id)
    {
        try {
            Nilai::findOrFail($id)->delete();

            return redirect()->route('nilai')
                ->with('success', 'Nilai berhasil dihapus');
        } catch (Throwable $e) {
            Log::error('Gagal menghapus nilai: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus nilai.');
        }
    }

    /**
     * Hitung nilai akhir dengan bobot: Tugas 30%, UTS 30%, UAS 40%.
     */
    private function hitungNilaiAkhir($tugas, $uts, $uas): float
    {
        return round(($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4), 2);
    }

    /**
     * Konversi nilai akhir menjadi grade huruf.
     */
    private function grade($nilaiAkhir): string
    {
        if ($nilaiAkhir >= 85) return 'A';
        if ($nilaiAkhir >= 70) return 'B';
        if ($nilaiAkhir >= 60) return 'C';
        if ($nilaiAkhir >= 50) return 'D';
        return 'E';
    }
}
