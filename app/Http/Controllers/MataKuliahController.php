<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $matakuliah = MataKuliah::all();

        return view('mata-kuliah.index', compact('matakuliah'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('mata-kuliah.create-mata-kuliah');
    }

    // Aturan validasi (dipakai store & update)
    private function rules(): array
    {
        return [
            'kode_mk'  => 'required|string|max:20',
            'nama_mk'  => 'required|string|max:255',
            'sks'      => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:14',
        ];
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        MataKuliah::create($validated);

        return redirect()->route('mata-kuliah')
            ->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);

        return view('mata-kuliah.edit-mata-kuliah', compact('matakuliah'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->rules());

        $matakuliah = MataKuliah::findOrFail($id);
        $matakuliah->update($validated);

        return redirect()->route('mata-kuliah')
            ->with('success', 'Mata kuliah berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        MataKuliah::findOrFail($id)->delete();

        return redirect()->route('mata-kuliah')
            ->with('success', 'Mata kuliah berhasil dihapus');
    }
}
