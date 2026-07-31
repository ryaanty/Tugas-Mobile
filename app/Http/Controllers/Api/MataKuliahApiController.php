<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MataKuliahRequest;
use App\Http\Resources\MataKuliahResource;
use App\Models\MataKuliah;

class MataKuliahApiController extends Controller
{
    public function index()
    {
        return MataKuliahResource::collection(MataKuliah::all());
    }

    public function store(MataKuliahRequest $request)
    {
        $data = MataKuliah::create($request->validated());

        return new MataKuliahResource($data);
    }

    public function show(MataKuliah $mataKuliah)
    {
        return new MataKuliahResource($mataKuliah);
    }

    public function update(MataKuliahRequest $request, MataKuliah $mataKuliah)
    {
        $mataKuliah->update($request->validated());

        return new MataKuliahResource($mataKuliah);
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}