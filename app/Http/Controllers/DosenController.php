<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::all();

        return view('data-dosen.index', compact('dosen'));
    }

    public function create()
    {
        return view('data-dosen.create-dosen');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn' => 'required|unique:dosens,nidn',
            'nama' => 'required',
            'email' => 'required',
            'no_hp' => 'required',
            'alamat' => 'nullable',
            'fakultas' => 'required',
            'prodi' => 'required',
            'status' => 'required',
        ]);

        Dosen::create([
            'nidn' => $request->nidn,
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'fakultas' => $request->fakultas,
            'prodi' => $request->prodi,
            'status' => $request->status,
        ]);

        return redirect()->route('data-dosen')
            ->with('success', 'Data dosen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $dosen = Dosen::findOrFail($id);

        return view('data-dosen.edit-dosen', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nidn' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'no_hp' => 'required',
            'alamat' => 'nullable',
            'fakultas' => 'required',
            'prodi' => 'required',
            'status' => 'required',
        ]);

        $dosen = Dosen::findOrFail($id);

        $dosen->update([
            'nidn' => $request->nidn,
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'fakultas' => $request->fakultas,
            'prodi' => $request->prodi,
            'status' => $request->status,
        ]);

        return redirect()->route('data-dosen')
            ->with('success', 'Data dosen berhasil diupdate');
    }

    public function destroy($id)
    {
        $dosen = Dosen::findOrFail($id);

        $dosen->delete();

        return redirect()->route('data-dosen')
            ->with('success', 'Data dosen berhasil dihapus');
    }
}