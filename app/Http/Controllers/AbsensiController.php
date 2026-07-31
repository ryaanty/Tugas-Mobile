<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use App\Models\JadwalKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class AbsensiController extends Controller
{
    /**
     * TAMPIL DATA ABSENSI
     */
    public function index()
    {
        $absensi = Absensi::with(['mahasiswa', 'jadwal'])->latest('tanggal')->get();

        return view('absensi.index', compact('absensi'));
    }

    /**
     * FORM CREATE ABSENSI
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();
        $jadwal = JadwalKuliah::all();

        return view('absensi.create-absensi', compact('mahasiswa', 'jadwal'));
    }

    /**
     * Aturan validasi dasar (dipakai oleh store & update).
     */
    private function rules(): array
    {
        return [
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'jadwal_id'    => 'required|exists:jadwal_kuliah,id',
            'tanggal'      => 'required|date',
            'status'       => 'required|in:Hadir,Izin,Sakit,Alpha',
        ];
    }

    /**
     * SIMPAN DATA ABSENSI
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        try {
            Absensi::create($validated);

            return redirect()->route('absensi')
                ->with('success', 'Absensi berhasil ditambahkan');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan absensi: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan absensi. Silakan coba lagi.');
        }
    }

    /**
     * FORM EDIT ABSENSI
     */
    public function edit($id)
    {
        $absensi = Absensi::findOrFail($id);
        $mahasiswa = Mahasiswa::orderBy('nama')->get();
        $jadwal = JadwalKuliah::all();

        return view('absensi.edit-absensi', compact('absensi', 'mahasiswa', 'jadwal'));
    }

    /**
     * UPDATE ABSENSI
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->rules());

        try {
            $absensi = Absensi::findOrFail($id);
            $absensi->update($validated);

            return redirect()->route('absensi')
                ->with('success', 'Absensi berhasil diupdate');
        } catch (Throwable $e) {
            Log::error('Gagal mengupdate absensi: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate absensi. Silakan coba lagi.');
        }
    }

    /**
     * HAPUS DATA
     */
    public function destroy($id)
    {
        try {
            Absensi::findOrFail($id)->delete();

            return redirect()->route('absensi')
                ->with('success', 'Absensi berhasil dihapus');
        } catch (Throwable $e) {
            Log::error('Gagal menghapus absensi: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus absensi.');
        }
    }
}
