<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class KrsController extends Controller
{
    /**
     * TAMPIL DATA KRS
     */
    public function index()
    {
        $krs = Krs::with('mahasiswa')->latest()->get();

        return view('krs.index', compact('krs'));
    }

    /**
     * FORM TAMBAH KRS
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('krs.create', compact('mahasiswa'));
    }

    /**
     * SIMPAN DATA KRS (mahasiswa_id wajib dipilih saat create)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah'  => 'required|string|max:255',
            'sks'          => 'required|integer|min:1|max:24',
            'semester'     => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        try {
            Krs::create($validated);

            return redirect()
                ->route('krs')
                ->with('success', 'Data KRS berhasil ditambahkan');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan KRS: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data KRS. Silakan coba lagi.');
        }
    }

    /**
     * FORM EDIT KRS
     */
    public function edit($id)
    {
        $krs = Krs::findOrFail($id);
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('krs.edit-krs', compact('krs', 'mahasiswa'));
    }

    /**
     * UPDATE DATA KRS
     * Catatan: form edit tidak menyertakan pilihan mahasiswa, sehingga
     * mahasiswa_id sengaja tidak diubah (mengikuti perilaku form yang ada).
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'mata_kuliah'  => 'required|string|max:255',
            'sks'          => 'required|integer|min:1|max:24',
            'semester'     => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        try {
            $krs = Krs::findOrFail($id);
            $krs->update($validated);

            return redirect()
                ->route('krs')
                ->with('success', 'Data KRS berhasil diupdate');
        } catch (Throwable $e) {
            Log::error('Gagal mengupdate KRS: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate data KRS. Silakan coba lagi.');
        }
    }

    /**
     * HAPUS DATA KRS
     */
    public function destroy($id)
    {
        try {
            $krs = Krs::findOrFail($id);
            $krs->delete();

            return redirect()
                ->route('krs')
                ->with('success', 'Data KRS berhasil dihapus');
        } catch (Throwable $e) {
            Log::error('Gagal menghapus KRS: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus data KRS.');
        }
    }
}
