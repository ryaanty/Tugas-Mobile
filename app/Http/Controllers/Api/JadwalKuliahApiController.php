<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalKuliahRequest;
use App\Http\Resources\JadwalKuliahResource;
use App\Models\JadwalKuliah;

class JadwalKuliahApiController extends Controller
{
    public function index()
    {
        return JadwalKuliahResource::collection(JadwalKuliah::all());
    }

    public function store(JadwalKuliahRequest $request)
    {
        $jadwal = JadwalKuliah::create($request->validated());

        return new JadwalKuliahResource($jadwal);
    }

    public function show(JadwalKuliah $jadwalKuliah)
    {
        return new JadwalKuliahResource($jadwalKuliah);
    }

    public function update(JadwalKuliahRequest $request, JadwalKuliah $jadwalKuliah)
    {
        $jadwalKuliah->update($request->validated());

        return new JadwalKuliahResource($jadwalKuliah);
    }

    public function destroy(JadwalKuliah $jadwalKuliah)
    {
        $jadwalKuliah->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}