<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\NilaiRequest;
use App\Http\Resources\NilaiResource;
use App\Models\Nilai;

class NilaiApiController extends Controller
{
    public function index()
    {
        return NilaiResource::collection(Nilai::all());
    }

    public function store(NilaiRequest $request)
    {
        $nilai = Nilai::create($request->validated());

        return new NilaiResource($nilai);
    }

    public function show(Nilai $nilai)
    {
        return new NilaiResource($nilai);
    }

    public function update(NilaiRequest $request, Nilai $nilai)
    {
        $nilai->update($request->validated());

        return new NilaiResource($nilai);
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}