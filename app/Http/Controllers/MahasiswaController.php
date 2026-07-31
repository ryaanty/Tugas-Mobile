<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // =========================
    // MAHASISWA
    // =========================

    public function index()
    {
        $mahasiswa = Mahasiswa::all();

        return view('data-mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('data-mahasiswa.create-mahasiswa');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'              => 'required|string|max:50|unique:mahasiswas,nim',
            'nama'             => 'required|string|max:255',
            'tempat_lahir'     => 'required|string|max:255',
            'tanggal_lahir'    => 'required|date',
            'jenis_kelamin'    => 'required|string',
            'agama'            => 'required|string',
            'alamat'           => 'required|string',
            'no_hp'            => 'required|string|max:20',
            'email'            => 'required|email|max:255',
            'prodi'            => 'required|string|max:255',
            'fakultas'         => 'required|string|max:255',
            'angkatan'         => 'required|string|max:10',
            'semester'         => 'required|string|max:10',
            'kelas'            => 'required|string|max:10',
            'status_mahasiswa' => 'required|string',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('data-mahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        return view('data-mahasiswa.edit-mahasiswa', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nim'              => 'required|string|max:50|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama'             => 'required|string|max:255',
            'tempat_lahir'     => 'required|string|max:255',
            'tanggal_lahir'    => 'required|date',
            'jenis_kelamin'    => 'required|string',
            'agama'            => 'required|string',
            'alamat'           => 'required|string',
            'no_hp'            => 'required|string|max:20',
            'email'            => 'required|email|max:255',
            'prodi'            => 'required|string|max:255',
            'fakultas'         => 'required|string|max:255',
            'angkatan'         => 'required|string|max:10',
            'semester'         => 'required|string|max:10',
            'kelas'            => 'required|string|max:10',
            'status_mahasiswa' => 'required|string',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('data-mahasiswa')
            ->with('success', 'Data mahasiswa berhasil diupdate');
    }

    public function destroy($id)
    {
        Mahasiswa::findOrFail($id)->delete();

        return redirect()->route('data-mahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus');
    }
}
