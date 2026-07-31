<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KrsRequest;
use App\Http\Resources\KrsResource;
use App\Models\Krs;

class KrsApiController extends Controller
{
    public function index()
    {
        return KrsResource::collection(Krs::all());
    }

    public function store(KrsRequest $request)
    {
        $krs = Krs::create($request->validated());

        return new KrsResource($krs);
    }

    public function show(Krs $kr)
    {
        return new KrsResource($kr);
    }

    public function update(KrsRequest $request, Krs $kr)
    {
        $kr->update($request->validated());

        return new KrsResource($kr);
    }

    public function destroy(Krs $kr)
    {
        $kr->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}