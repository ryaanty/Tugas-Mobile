<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HakAkses;

class HakAksesController extends Controller
{
    public function index()
    {
        $hakakses = HakAkses::all();

        return view('hak-akses.index', compact('hakakses'));
    }

    public function create()
    {
        return view('hak-akses.create-hak-akses'); 
        // atau ganti jadi 'hak-akses.create' kalau file kamu rename
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required',
            'deskripsi' => 'required',
        ]);

        $hakakses = new HakAkses();

        $hakakses->role = $request->role;
        $hakakses->deskripsi = $request->deskripsi;

        $hakakses->view = $request->has('view');
        $hakakses->create = $request->has('create');
        $hakakses->update = $request->has('update');
        $hakakses->delete = $request->has('delete');
        $hakakses->manage_user = $request->has('manage_user');

        $hakakses->status = $request->status ?? 'Aktif';

        $hakakses->save();

        return redirect()->route('hak-akses')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $hakakses = HakAkses::findOrFail($id);

        return view('hak-akses.edit-hak-akses', compact('hakakses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role' => 'required',
            'deskripsi' => 'required',
        ]);

        $hakakses = HakAkses::findOrFail($id);

        $hakakses->role = $request->role;
        $hakakses->deskripsi = $request->deskripsi;

        $hakakses->view = $request->has('view');
        $hakakses->create = $request->has('create');
        $hakakses->update = $request->has('update');
        $hakakses->delete = $request->has('delete');
        $hakakses->manage_user = $request->has('manage_user');

        $hakakses->status = $request->status ?? $hakakses->status;

        $hakakses->save();

        return redirect()->route('hak-akses')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $hakakses = HakAkses::findOrFail($id);
        $hakakses->delete();

        return redirect()->route('hak-akses')
            ->with('success', 'Data berhasil dihapus');
    }
}