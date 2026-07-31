<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalKuliah;

class JadwalKuliahController extends Controller
{
    public function index()
    {
        $jadwal = JadwalKuliah::all();
        return view('jadwal-kuliah.index', compact('jadwal'));
    }

    public function create()
    {
        return view('jadwal-kuliah.create');
    }

    // Aturan validasi (dipakai store & update)
    private function rules(): array
    {
        return [
            'hari'         => 'required|string|max:20',
            'jam_mulai'    => 'required|string|max:10',
            'jam_selesai'  => 'required|string|max:10',
            'mata_kuliah'  => 'required|string|max:255',
            'dosen'        => 'required|string|max:255',
            'ruangan'      => 'required|string|max:50',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        JadwalKuliah::create($validated);

        return redirect()->route('jadwal-kuliah')
            ->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jadwal = JadwalKuliah::findOrFail($id);

        return view('jadwal-kuliah.edit-jadwal-kuliah', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->rules());

        $jadwal = JadwalKuliah::findOrFail($id);
        $jadwal->update($validated);

        return redirect()->route('jadwal-kuliah')
            ->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy($id)
    {
        JadwalKuliah::findOrFail($id)->delete();

        return redirect()->route('jadwal-kuliah')
            ->with('success', 'Jadwal berhasil dihapus');
    }
}
